<?php

namespace App\Http\Controllers;

use App\Models\AssistanceProgram;
use App\Models\Barangay;
use App\Models\Distribution;
use App\Models\Farm;
use App\Models\Farmer;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AgricultureController extends Controller
{
    private function roleView(string $view): string
    {
        $admin = auth()->user()->isAdmin();
        $role = $admin ? 'admin' : 'user';
        $viewNames = [
            'farmers.index' => $role.'.farmers',
            'farmers.form' => $role.'.farmer-form',
            'farmers.crop-types' => $role.'.crop-types',
            'farms.index' => $role.'.farms',
            'farms.form' => $role.'.farm-form',
            'assistance.index' => $role.'.assistance',
            'distributions.index' => $role.'.distributions',
            'distributions.overview' => $role.'.distribution-overview',
            'barangays.index' => $role.'.barangays',
            'notifications.index' => $role.'.notifications',
            'profile.index' => $role.'.profile',
            'reports.index' => $role.'.reports',
            'settings.index' => $role.'.settings',
        ];

        return $viewNames[$view] ?? $role.'.'.$view;
    }

    private function farmers(): Builder
    {
        $query = Farmer::query();
        if (! auth()->user()->isAdmin()) {
            $query->where('barangay', auth()->user()->barangay);
        }

        return $query;
    }

    private function programs(): Builder
    {
        return AssistanceProgram::query();
    }

    public function dashboard()
    {
        $farmers = $this->farmers();
        $ids = (clone $farmers)->select('id');
        $programs = $this->programs();
        if (auth()->user()->isAdmin()) {
            $programs->withSum('distributions as distributed_quantity', 'quantity');
        } else {
            $programs->withSum(['distributions as distributed_quantity' => fn ($query) => $query
                ->whereIn('farmer_id', (clone $farmers)->select('id'))
                ->where('status', 'Distributed')], 'quantity');
        }
        $activities = (clone $farmers)->latest()->take(2)->get()->map(fn ($farmer) => (object) [
            'kind' => 'registration', 'date' => $farmer->created_at, 'title' => 'New Farmer Registered',
            'detail' => $farmer->name.' · '.$farmer->barangay,
        ])->concat(Distribution::with(['farmer', 'assistanceProgram'])->whereIn('farmer_id', (clone $farmers)->select('id'))
            ->latest('distribution_date')->take(4)->get()->map(fn ($distribution) => (object) [
                'kind' => $distribution->status === 'Pending' ? 'pending' : 'distribution',
                'date' => $distribution->distribution_date, 'title' => $distribution->status === 'Pending' ? 'Request Pending' : 'Assistance Distributed',
                'detail' => $distribution->assistanceProgram->item.' · '.$distribution->farmer->name,
            ]))->sortByDesc('date')->take(4)->values();
        $data = [
            'totalFarmers' => (clone $farmers)->count(),
            'activeFarmers' => (clone $farmers)->where('status', 'Active')->count(),
            'assistanceGiven' => Distribution::whereIn('farmer_id', $ids)->where('status', 'Distributed')->count(),
            'pending' => Distribution::whereIn('farmer_id', $ids)->where('status', 'Pending')->count(),
            'barangayCount' => auth()->user()->isAdmin()
                ? Barangay::count()
                : Barangay::where('name', auth()->user()->barangay)->count(),
            'programs' => $programs->get(),
            'cropTypes' => Farm::query()->join('farmers', 'farmers.id', '=', 'farms.farmer_id')->whereIn('farms.farmer_id', (clone $farmers)->select('id'))->select('farms.crop_type')->selectRaw('count(*) as total')->groupBy('farms.crop_type')->orderByDesc('total')->take(5)->get(),
            'recent' => Distribution::with(['farmer', 'assistanceProgram'])->whereIn('farmer_id', $ids)->latest('distribution_date')->take(6)->get(),
            'activities' => $activities,
            'barangays' => (clone $farmers)->select('barangay', DB::raw('count(*) as total'))->groupBy('barangay')->orderByDesc('total')->take(6)->get(),
        ];

        return view($this->roleView('dashboard'), $data);
    }

    public function barangaysIndex(Request $request)
    {
        $farmers = $this->farmers();
        $barangayRows = Barangay::query()
            ->leftJoin('farmers', 'farmers.barangay', '=', 'barangays.name')
            ->leftJoin('farms', 'farms.farmer_id', '=', 'farmers.id')
            ->when(! auth()->user()->isAdmin(), fn ($query) => $query->where('barangays.name', auth()->user()->barangay))
            ->select('barangays.id', 'barangays.name as barangay')
            ->selectRaw('COUNT(DISTINCT farmers.id) as farmers_count')
            ->selectRaw('COUNT(farms.id) as farm_records')
            ->selectRaw("COUNT(DISTINCT CASE WHEN farmers.status = 'Active' THEN farmers.id END) as active_farmers")
            ->groupBy('barangays.id', 'barangays.name')
            ->orderBy('barangays.name')
            ->get();

        $support = Distribution::query()
            ->join('farmers', 'farmers.id', '=', 'distributions.farmer_id')
            ->join('assistance_programs', 'assistance_programs.id', '=', 'distributions.assistance_program_id')
            ->where('distributions.status', 'Distributed')
            ->when(! auth()->user()->isAdmin(), fn ($query) => $query->where('farmers.barangay', auth()->user()->barangay))
            ->select('farmers.barangay', 'assistance_programs.item')
            ->selectRaw('COUNT(distributions.id) as received_count')
            ->groupBy('farmers.barangay', 'assistance_programs.item')
            ->orderByDesc('received_count')
            ->get()
            ->groupBy('barangay');

        return view($this->roleView('barangays.index'), [
            'barangays' => $barangayRows,
            'totalFarmers' => (clone $farmers)->count(),
            'activeFarmers' => (clone $farmers)->where('status', 'Active')->count(),
            'assistanceReceived' => Distribution::where('status', 'Distributed')->whereIn('farmer_id', (clone $farmers)->select('id'))->count(),
            'support' => $support,
        ]);
    }

    public function barangayStore(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $request->merge(['name' => trim((string) $request->input('name'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:barangays,name'],
        ]);

        Barangay::create(['name' => $data['name'], 'created_by' => auth()->id()]);

        return redirect()->route('barangays.index')->with('success', 'Malampusong nadugang ang barangay.');
    }

    public function barangayUpdate(Request $request, Barangay $barangay): RedirectResponse
    {
        $request->merge(['name' => trim((string) $request->input('name'))]);
        $data = $request->validate(['name' => ['required', 'string', 'max:120', 'unique:barangays,name,'.$barangay->id]]);
        $oldName = $barangay->name;
        DB::transaction(function () use ($barangay, $data, $oldName): void {
            $barangay->update(['name' => trim($data['name'])]);
            Farmer::where('barangay', $oldName)->update(['barangay' => trim($data['name'])]);
            User::where('barangay', $oldName)->update(['barangay' => trim($data['name'])]);
        });

        return redirect()->route('barangays.index')->with('success', 'Na-update ang barangay ug ang mga naka-assign nga records.');
    }

    public function barangayDelete(Barangay $barangay): RedirectResponse
    {
        if (Farmer::where('barangay', $barangay->name)->exists() || User::where('barangay', $barangay->name)->exists()) {
            return back()->withErrors(['barangay' => 'Dili ma-delete ang barangay nga gigamit pa sa farmer o user records.']);
        }
        $barangay->delete();

        return redirect()->route('barangays.index')->with('success', 'Na-delete ang barangay.');
    }

    public function usersIndex(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $users = User::query()
            ->when($request->filled('q'), fn ($query) => $query->where(function ($search) use ($request) {
                $term = '%'.$request->q.'%';
                $search->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('role', 'like', $term)
                    ->orWhere('barangay', 'like', $term);
            }))
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.users', [
            'users' => $users,
            'totalUsers' => User::count(),
            'administrators' => User::where('role', 'Administrator')->count(),
            'secretaries' => User::where('role', 'Barangay Secretary')->count(),
            'assignedBarangays' => User::whereNotNull('barangay')->where('barangay', '<>', '')->distinct()->count('barangay'),
        ]);
    }

    public function userCreate()
    {
        return view('admin.user-form', ['managedUser' => new User, 'barangays' => Barangay::orderBy('name')->get()]);
    }

    public function userStore(Request $request): RedirectResponse
    {
        $data = $this->validateManagedUser($request);
        User::create($data);

        return redirect()->route('users.index')->with('success', 'Malampusong nahimo ang user account.');
    }

    public function userEdit(User $user)
    {
        return view('admin.user-form', ['managedUser' => $user, 'barangays' => Barangay::orderBy('name')->get()]);
    }

    public function userUpdate(Request $request, User $user): RedirectResponse
    {
        $data = $this->validateManagedUser($request, $user);
        abort_if($user->is(auth()->user()) && $data['role'] !== $user->role, 422, 'Dili nimo mausab ang role sa imong kaugalingong account.');
        abort_if($user->isAdmin() && $data['role'] !== 'Administrator' && User::where('role', 'Administrator')->count() <= 1, 422, 'Kinahanglan magpabilin ang labing menos usa ka administrator.');
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Na-update ang user account.');
    }

    public function userDelete(User $user): RedirectResponse
    {
        abort_if($user->is(auth()->user()), 422, 'Dili ma-delete ang account nga imong gigamit.');
        abort_if($user->isAdmin() && User::where('role', 'Administrator')->count() <= 1, 422, 'Kinahanglan magpabilin ang labing menos usa ka administrator.');
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Na-delete ang user account.');
    }

    private function validateManagedUser(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email,'.($user?->id ?? 'NULL')],
            'role' => ['required', 'in:Administrator,Barangay Secretary'],
            'barangay' => [$request->input('role') === 'Administrator' ? 'nullable' : 'required', 'string', 'max:120', 'exists:barangays,name'],
            'contact' => ['nullable', 'string', 'max:30'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);

        $data['barangay'] = $data['role'] === 'Administrator' ? null : $data['barangay'];

        return $data;
    }

    public function farmersIndex(Request $request)
    {
        $status = in_array($request->query('status'), ['Active', 'Inactive'], true) ? $request->query('status') : null;
        $rows = $this->farmers()->withCount('farms')->when($status, fn ($q) => $q->where('status', $status))->when($request->filled('q'), fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', '%'.$request->q.'%')->orWhere('beneficiary_code', 'like', '%'.$request->q.'%')->orWhere('barangay', 'like', '%'.$request->q.'%')))->latest()->paginate(12)->withQueryString();

        return view($this->roleView('farmers.index'), ['farmers' => $rows, 'editing' => null, 'selectedStatus' => $status]);
    }

    public function farmerCreate()
    {
        return view($this->roleView('farmers.form'), ['farmer' => new Farmer, 'barangays' => Barangay::orderBy('name')->get()]);
    }

    public function farmerStore(Request $request): RedirectResponse
    {
        $data = $this->validateFarmer($request);
        $data['barangay'] = auth()->user()->isAdmin() ? $data['barangay'] : auth()->user()->barangay;
        $data['beneficiary_code'] = 'PLR-'.now()->format('y').'-'.strtoupper(bin2hex(random_bytes(3)));
        $data['registered_by'] = auth()->id();
        $farmer = Farmer::create($data);
        SystemNotification::create(['user_id' => auth()->id(), 'title' => 'Beneficiary registered', 'body' => $farmer->name.' was added to the farmer records.', 'kind' => 'success']);

        return redirect()->route('farmers.index')->with('success', 'Malampusong narehistro ang benepisyaryo.');
    }

    public function farmerEdit(Farmer $farmer)
    {
        abort_unless($this->farmers()->whereKey($farmer->id)->exists(), 403);

        return view($this->roleView('farmers.form'), ['farmer' => $farmer, 'barangays' => Barangay::orderBy('name')->get()]);
    }

    public function farmerUpdate(Request $request, Farmer $farmer): RedirectResponse
    {
        abort_unless($this->farmers()->whereKey($farmer->id)->exists(), 403);
        $data = $this->validateFarmer($request, true);
        if (! auth()->user()->isAdmin()) {
            $data['barangay'] = auth()->user()->barangay;
        }
        $farmer->update($data);

        return redirect()->route('farmers.index')->with('success', 'Na-update ang farmer record.');
    }

    public function farmerStatus(Farmer $farmer): RedirectResponse
    {
        abort_unless($this->farmers()->whereKey($farmer->id)->exists(), 403);
        $farmer->update(['status' => $farmer->status === 'Active' ? 'Inactive' : 'Active']);

        return back()->with('success', 'Na-update ang status sa farmer.');
    }

    public function farmerDelete(Farmer $farmer): RedirectResponse
    {
        abort_unless($this->farmers()->whereKey($farmer->id)->exists(), 403);
        if ($farmer->farms()->exists() || $farmer->distributions()->exists()) {
            return back()->withErrors(['farmer' => 'Dili ma-delete ang farmer nga naa nay farm o distribution records. I-deactivate kini aron mapabilin ang history.']);
        }
        $farmer->delete();

        return back()->with('success', 'Na-delete ang farmer record.');
    }

    private function validateFarmer(Request $request, bool $updating = false): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:140'], 'sex' => ['required', 'in:Male,Female,Prefer not to say'],
            'age' => ['nullable', 'integer', 'between:18,120'], 'contact' => ['nullable', 'string', 'max:30'],
            'household_size' => ['required', 'integer', 'between:1,100'], 'address' => ['nullable', 'string', 'max:220'],
            'barangay' => auth()->user()->isAdmin()
                ? ['required', 'string', 'max:120', 'exists:barangays,name']
                : ['nullable', 'string', 'max:120'],
            'status' => [$updating ? 'required' : 'nullable', 'in:Active,Inactive'],
        ]);
    }

    public function farmsIndex(Request $request)
    {
        $farmerIds = $this->farmers()->select('id');
        $farms = Farm::with('farmer')->whereIn('farmer_id', $farmerIds)->when($request->filled('crop_type'), fn ($query) => $query->where('crop_type', $request->query('crop_type')))->latest()->paginate(12)->withQueryString();

        return view($this->roleView('farms.index'), compact('farms'));
    }

    public function cropTypesOverview()
    {
        $farmerIds = $this->farmers()->select('id');
        $cropTypes = Farm::query()
            ->join('farmers', 'farmers.id', '=', 'farms.farmer_id')
            ->whereIn('farms.farmer_id', $farmerIds)
            ->select('farms.crop_type')
            ->selectRaw('COUNT(farms.id) as farm_records')
            ->selectRaw('COUNT(DISTINCT farms.farmer_id) as farmers_count')
            ->selectRaw('SUM(farms.area_ha) as total_area')
            ->selectRaw('AVG(farms.area_ha) as average_area')
            ->groupBy('farms.crop_type')
            ->orderByDesc('farm_records')
            ->get();

        $topBarangays = Farm::query()
            ->join('farmers', 'farmers.id', '=', 'farms.farmer_id')
            ->whereIn('farms.farmer_id', $this->farmers()->select('id'))
            ->select('farms.crop_type', 'farmers.barangay')
            ->selectRaw('COUNT(farms.id) as farm_records')
            ->groupBy('farms.crop_type', 'farmers.barangay')
            ->orderByDesc('farm_records')
            ->get()
            ->groupBy('crop_type');

        return view($this->roleView('farmers.crop-types'), [
            'cropTypes' => $cropTypes,
            'totalFarmRecords' => Farm::whereIn('farmer_id', $this->farmers()->select('id'))->count(),
            'totalFarmers' => $this->farmers()->count(),
            'topBarangays' => $topBarangays,
        ]);
    }

    public function farmCreate()
    {
        return view($this->roleView('farms.form'), ['farm' => new Farm, 'farmers' => $this->farmers()->orderBy('name')->get()]);
    }

    public function farmEdit(Farm $farm)
    {
        abort_unless($this->farmers()->whereKey($farm->farmer_id)->exists(), 403);

        return view($this->roleView('farms.form'), ['farm' => $farm, 'farmers' => $this->farmers()->orderBy('name')->get()]);
    }

    public function farmStore(Request $request): RedirectResponse
    {
        $data = $this->validateFarm($request);
        abort_unless($this->farmers()->whereKey($data['farmer_id'])->exists(), 403);
        Farm::create($data);

        return redirect()->route('farms.index')->with('success', 'Na-save ang farm information.');
    }

    public function farmUpdate(Request $request, Farm $farm): RedirectResponse
    {
        abort_unless($this->farmers()->whereKey($farm->farmer_id)->exists(), 403);
        $data = $this->validateFarm($request);
        abort_unless($this->farmers()->whereKey($data['farmer_id'])->exists(), 403);
        $farm->update($data);

        return redirect()->route('farms.index')->with('success', 'Na-update ang farm information.');
    }

    private function validateFarm(Request $request): array
    {
        return $request->validate([
            'farmer_id' => ['required', 'exists:farmers,id'],
            'crop_type' => ['required', 'string', 'max:100'],
            'area_ha' => ['required', 'numeric', 'min:0', 'max:999999'],
            'location' => ['nullable', 'string', 'max:160'],
            'season' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    public function farmDelete(Farm $farm): RedirectResponse
    {
        abort_unless($this->farmers()->whereKey($farm->farmer_id)->exists(), 403);
        $farm->delete();

        return back()->with('success', 'Natangtang ang farm record.');
    }

    public function assistanceIndex()
    {
        $programs = $this->programs()->withSum('distributions as distributed_quantity', 'quantity')->latest()->paginate(12);

        return view($this->roleView('assistance.index'), compact('programs'));
    }

    public function assistanceStore(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $data = $this->validateAssistanceProgram($request);
        $data['created_by'] = auth()->id();
        AssistanceProgram::create($data);
        SystemNotification::create(['title' => 'New assistance program', 'body' => $data['program_name'].' is now available for beneficiary distribution.', 'kind' => 'info']);

        return back()->with('success', 'Na-save ang assistance program.');
    }

    public function assistanceUpdate(Request $request, AssistanceProgram $program): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $data = $this->validateAssistanceProgram($request);
        if ($program->distributions()->exists() && $data['unit'] !== $program->unit) {
            return back()->withErrors(['unit' => 'Dili na mausab ang unit kay naa nay distribution records.'])->withInput();
        }
        $program->update($data);

        return back()->with('success', 'Na-update ang assistance program.');
    }

    private function validateAssistanceProgram(Request $request): array
    {
        return $request->validate([
            'program_name' => ['required', 'string', 'max:150'],
            'item' => ['required', 'string', 'max:120'],
            'release_date' => ['nullable', 'date'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:40'],
            'status' => ['required', 'in:Scheduled,Ongoing,Completed'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    public function assistanceDelete(AssistanceProgram $program): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        if ($program->distributions()->exists()) {
            return back()->withErrors(['program' => 'Dili ma-delete ang program nga naa nay distribution records.']);
        }
        $program->delete();

        return back()->with('success', 'Natangtang ang program.');
    }

    public function distributionsIndex(Request $request)
    {
        $ids = $this->farmers()->select('id');
        $status = in_array($request->query('status'), ['Distributed', 'Pending'], true) ? $request->query('status') : null;
        $distributions = Distribution::with(['farmer', 'assistanceProgram'])->whereIn('farmer_id', $ids)->when($status, fn ($query) => $query->where('status', $status))->latest('distribution_date')->paginate(12)->withQueryString();
        $farmers = $this->farmers()->where('status', 'Active')->orderBy('name')->get();
        $programs = $this->programs()->whereIn('status', ['Scheduled', 'Ongoing'])->orderBy('release_date')->get();

        return view($this->roleView('distributions.index'), compact('distributions', 'farmers', 'programs', 'status'));
    }

    public function distributionOverview()
    {
        $farmerIds = $this->farmers()->select('id');
        $quantities = Distribution::query()
            ->join('assistance_programs', 'assistance_programs.id', '=', 'distributions.assistance_program_id')
            ->whereIn('distributions.farmer_id', $farmerIds)
            ->where('distributions.status', 'Distributed')
            ->select('assistance_programs.item')
            ->selectRaw('SUM(distributions.quantity) as total_quantity')
            ->groupBy('assistance_programs.item')
            ->orderByDesc('total_quantity')
            ->get();
        $completed = Distribution::whereIn('farmer_id', $farmerIds)->where('status', 'Distributed')->count();
        $pending = Distribution::whereIn('farmer_id', $farmerIds)->where('status', 'Pending')->count();
        $total = $completed + $pending;

        return view($this->roleView('distributions.overview'), [
            'quantities' => $quantities,
            'totalQuantity' => max(1, (float) $quantities->sum('total_quantity')),
            'efficiency' => $total > 0 ? round(($completed / $total) * 100) : 0,
            'completed' => $completed,
            'pending' => $pending,
            'recent' => Distribution::with(['farmer', 'assistanceProgram'])
                ->whereIn('farmer_id', $farmerIds)
                ->where('status', 'Distributed')
                ->latest('distribution_date')
                ->take(6)
                ->get(),
        ]);
    }

    public function distributionStore(Request $request): RedirectResponse
    {
        $data = $request->validate(['farmer_id' => ['required', 'exists:farmers,id'], 'assistance_program_id' => ['required', 'exists:assistance_programs,id'], 'quantity' => ['required', 'numeric', 'gt:0'], 'distribution_date' => ['required', 'date'], 'status' => ['required', 'in:Distributed,Pending'], 'received_by' => ['nullable', 'string', 'max:140'], 'notes' => ['nullable', 'string', 'max:1000']]);
        abort_unless($this->farmers()->whereKey($data['farmer_id'])->exists(), 403);
        $program = AssistanceProgram::findOrFail($data['assistance_program_id']);
        DB::transaction(function () use ($data, $program) {
            $locked = AssistanceProgram::whereKey($program->id)->lockForUpdate()->firstOrFail();
            if ($data['status'] === 'Distributed') {
                if ((float) $locked->quantity < (float) $data['quantity']) {
                    throw ValidationException::withMessages(['quantity' => 'Kulang ang stock sa program. Available: '.$locked->quantity.' '.$locked->unit.'.']);
                }
                $locked->decrement('quantity', $data['quantity']);
            }
            $data['recorded_by'] = auth()->id();
            Distribution::create($data);
        });

        return back()->with('success', 'Na-record ang beneficiary distribution.');
    }

    public function distributionStatus(Distribution $distribution): RedirectResponse
    {
        abort_unless($this->farmers()->whereKey($distribution->farmer_id)->exists(), 403);
        if ($distribution->status === 'Pending') {
            DB::transaction(function () use ($distribution) {
                $program = AssistanceProgram::whereKey($distribution->assistance_program_id)->lockForUpdate()->firstOrFail();
                if ((float) $program->quantity < (float) $distribution->quantity) {
                    throw ValidationException::withMessages(['distribution' => 'Kulang ang stock aron ma-release kini.']);
                }
                $program->decrement('quantity', $distribution->quantity);
                $distribution->update(['status' => 'Distributed']);
            });
        }

        return back()->with('success', 'Na-update ang distribution status.');
    }

    public function distributionDelete(Distribution $distribution): RedirectResponse
    {
        abort_unless($this->farmers()->whereKey($distribution->farmer_id)->exists(), 403);
        DB::transaction(function () use ($distribution): void {
            if ($distribution->status === 'Distributed') {
                AssistanceProgram::whereKey($distribution->assistance_program_id)
                    ->lockForUpdate()
                    ->firstOrFail()
                    ->increment('quantity', $distribution->quantity);
            }
            $distribution->delete();
        });

        return back()->with('success', 'Na-delete ang distribution record ug nauli ang stock kung na-release na.');
    }

    public function reports()
    {
        $ids = $this->farmers()->select('id');

        return view($this->roleView('reports.index'), [
            'farmers' => $this->farmers()->withCount('farms')->latest()->take(8)->get(),
            'distributions' => Distribution::with(['farmer', 'assistanceProgram'])->whereIn('farmer_id', $ids)->latest('distribution_date')->take(8)->get(),
            'programs' => $this->programs()->withSum('distributions as distributed_quantity', 'quantity')->get(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $type = $request->query('type', 'farmers');
        $rows = match ($type) {
            'distributions' => Distribution::with(['farmer', 'assistanceProgram'])->whereIn('farmer_id', $this->farmers()->select('id'))->get()->map(fn ($d) => [$d->distribution_date?->format('Y-m-d'), $d->farmer->beneficiary_code, $d->farmer->name, $d->farmer->barangay, $d->assistanceProgram->program_name, $d->assistanceProgram->item, $d->quantity, $d->status]),
            'programs' => $this->programs()->get()->map(fn ($p) => [$p->program_name, $p->item, $p->release_date?->format('Y-m-d'), $p->quantity, $p->unit, $p->status]),
            default => $this->farmers()->get()->map(fn ($f) => [$f->beneficiary_code, $f->name, $f->sex, $f->age, $f->contact, $f->household_size, $f->barangay, $f->status]),
        };
        $headers = match ($type) {
            'distributions' => ['Date', 'Beneficiary ID', 'Farmer', 'Barangay', 'Program', 'Item', 'Quantity', 'Status'], 'programs' => ['Program', 'Item', 'Release date', 'Available quantity', 'Unit', 'Status'], default => ['Beneficiary ID', 'Full name', 'Sex', 'Age', 'Contact', 'Household size', 'Barangay', 'Status']
        };

        return response()->streamDownload(function () use ($rows, $headers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            } fclose($out);
        }, 'placer-'.$type.'-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function notifications()
    {
        $notifications = SystemNotification::where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', auth()->id()))->latest()->paginate(20);

        return view($this->roleView('notifications.index'), compact('notifications'));
    }

    public function markNotificationsRead(): RedirectResponse
    {
        SystemNotification::where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', auth()->id()))->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Gimarkahan na nga nabasa ang notifications.');
    }

    public function profile()
    {
        return view($this->roleView('profile.index'), ['user' => auth()->user()]);
    }

    public function settings()
    {
        return view($this->roleView('settings.index'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:140'], 'email' => ['required', 'email', 'max:180', 'unique:users,email,'.auth()->id()], 'contact' => ['nullable', 'string', 'max:30']]);
        auth()->user()->update($data);

        return back()->with('success', 'Na-update ang profile.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate(['current_password' => ['required', 'current_password'], 'password' => ['required', 'confirmed', 'min:8']]);
        auth()->user()->update(['password' => $data['password']]);

        return back()->with('success', 'Na-update ang password.');
    }
}

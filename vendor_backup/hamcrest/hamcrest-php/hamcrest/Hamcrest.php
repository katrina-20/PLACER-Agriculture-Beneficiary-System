<?php

use Hamcrest\Arrays\IsArray;
use Hamcrest\Arrays\IsArrayContaining;
use Hamcrest\Arrays\IsArrayContainingInAnyOrder;
use Hamcrest\Arrays\IsArrayContainingInOrder;
use Hamcrest\Arrays\IsArrayContainingKey;
use Hamcrest\Arrays\IsArrayContainingKeyValuePair;
use Hamcrest\Arrays\IsArrayWithSize;
use Hamcrest\Collection\IsEmptyTraversable;
use Hamcrest\Collection\IsTraversableWithSize;
use Hamcrest\Core\AllOf;
use Hamcrest\Core\AnyOf;
use Hamcrest\Core\CombinableMatcher;
use Hamcrest\Core\DescribedAs;
use Hamcrest\Core\Every;
use Hamcrest\Core\HasToString;
use Hamcrest\Core\Is;
use Hamcrest\Core\IsAnything;
use Hamcrest\Core\IsCollectionContaining;
use Hamcrest\Core\IsEqual;
use Hamcrest\Core\IsIdentical;
use Hamcrest\Core\IsInstanceOf;
use Hamcrest\Core\IsNot;
use Hamcrest\Core\IsNull;
use Hamcrest\Core\IsSame;
use Hamcrest\Core\IsTypeOf;
use Hamcrest\Core\Set;
use Hamcrest\Number\IsCloseTo;
use Hamcrest\Number\OrderingComparison;
use Hamcrest\Text\IsEmptyString;
use Hamcrest\Text\IsEqualIgnoringCase;
use Hamcrest\Text\IsEqualIgnoringWhiteSpace;
use Hamcrest\Text\MatchesPattern;
use Hamcrest\Text\StringContains;
use Hamcrest\Text\StringContainsIgnoringCase;
use Hamcrest\Text\StringContainsInOrder;
use Hamcrest\Text\StringEndsWith;
use Hamcrest\Text\StringStartsWith;
use Hamcrest\Type\IsBoolean;
use Hamcrest\Type\IsCallable;
use Hamcrest\Type\IsDouble;
use Hamcrest\Type\IsInteger;
use Hamcrest\Type\IsNumeric;
use Hamcrest\Type\IsObject;
use Hamcrest\Type\IsResource;
use Hamcrest\Type\IsScalar;
use Hamcrest\Type\IsString;
use Hamcrest\Xml\HasXPath;

/*
 Copyright (c) 2009-2010 hamcrest.org
 */

// This file is generated from the static method @factory doctags.

if (! function_exists('assertThat')) {
    /**
     * Make an assertion and throw {@link Hamcrest_AssertionError} if it fails.
     *
     * Example:
     * <pre>
     * //With an identifier
     * assertThat("assertion identifier", $apple->flavour(), equalTo("tasty"));
     * //Without an identifier
     * assertThat($apple->flavour(), equalTo("tasty"));
     * //Evaluating a boolean expression
     * assertThat("some error", $a > $b);
     * </pre>
     */
    function assertThat(): void
    {
        $args = func_get_args();
        call_user_func_array(
            ['Hamcrest\MatcherAssert', 'assertThat'],
            $args
        );
    }
}

if (! function_exists('anArray')) {
    /**
     * Evaluates to true only if each $matcher[$i] is satisfied by $array[$i].
     */
    function anArray(/* args... */): IsArray
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Arrays\IsArray', 'anArray'], $args);
    }
}

if (! function_exists('hasItemInArray')) {
    /**
     * Evaluates to true if any item in an array satisfies the given matcher.
     *
     * @param  mixed  $item  as a {@link Hamcrest\Matcher} or a value.
     */
    function hasItemInArray($item): IsArrayContaining
    {
        return IsArrayContaining::hasItemInArray($item);
    }
}

if (! function_exists('hasValue')) {
    /**
     * Evaluates to true if any item in an array satisfies the given matcher.
     *
     * @param  mixed  $item  as a {@link Hamcrest\Matcher} or a value.
     */
    function hasValue($item): IsArrayContaining
    {
        return IsArrayContaining::hasItemInArray($item);
    }
}

if (! function_exists('arrayContainingInAnyOrder')) {
    /**
     * An array with elements that match the given matchers.
     */
    function arrayContainingInAnyOrder(/* args... */): IsArrayContainingInAnyOrder
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Arrays\IsArrayContainingInAnyOrder', 'arrayContainingInAnyOrder'], $args);
    }
}

if (! function_exists('containsInAnyOrder')) {
    /**
     * An array with elements that match the given matchers.
     */
    function containsInAnyOrder(/* args... */): IsArrayContainingInAnyOrder
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Arrays\IsArrayContainingInAnyOrder', 'arrayContainingInAnyOrder'], $args);
    }
}

if (! function_exists('arrayContaining')) {
    /**
     * An array with elements that match the given matchers in the same order.
     */
    function arrayContaining(/* args... */): IsArrayContainingInOrder
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Arrays\IsArrayContainingInOrder', 'arrayContaining'], $args);
    }
}

if (! function_exists('contains')) {
    /**
     * An array with elements that match the given matchers in the same order.
     */
    function contains(/* args... */): IsArrayContainingInOrder
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Arrays\IsArrayContainingInOrder', 'arrayContaining'], $args);
    }
}

if (! function_exists('hasKeyInArray')) {
    /**
     * Evaluates to true if any key in an array matches the given matcher.
     *
     * @param  mixed  $key  as a {@link Hamcrest\Matcher} or a value.
     */
    function hasKeyInArray($key): IsArrayContainingKey
    {
        return IsArrayContainingKey::hasKeyInArray($key);
    }
}

if (! function_exists('hasKey')) {
    /**
     * Evaluates to true if any key in an array matches the given matcher.
     *
     * @param  mixed  $key  as a {@link Hamcrest\Matcher} or a value.
     */
    function hasKey($key): IsArrayContainingKey
    {
        return IsArrayContainingKey::hasKeyInArray($key);
    }
}

if (! function_exists('hasKeyValuePair')) {
    /**
     * Test if an array has both an key and value in parity with each other.
     *
     * @param  mixed  $key
     * @param  mixed  $value
     */
    function hasKeyValuePair($key, $value): IsArrayContainingKeyValuePair
    {
        return IsArrayContainingKeyValuePair::hasKeyValuePair($key, $value);
    }
}

if (! function_exists('hasEntry')) {
    /**
     * Test if an array has both an key and value in parity with each other.
     *
     * @param  mixed  $key
     * @param  mixed  $value
     */
    function hasEntry($key, $value): IsArrayContainingKeyValuePair
    {
        return IsArrayContainingKeyValuePair::hasKeyValuePair($key, $value);
    }
}

if (! function_exists('arrayWithSize')) {
    /**
     * Does array size satisfy a given matcher?
     *
     * @param  Hamcrest\Matcher|int  $size  as a {@link Hamcrest\Matcher} or a value.
     */
    function arrayWithSize($size): IsArrayWithSize
    {
        return IsArrayWithSize::arrayWithSize($size);
    }
}

if (! function_exists('emptyArray')) {
    /**
     * Matches an empty array.
     */
    function emptyArray(): DescribedAs
    {
        return IsArrayWithSize::emptyArray();
    }
}

if (! function_exists('nonEmptyArray')) {
    /**
     * Matches an empty array.
     */
    function nonEmptyArray(): DescribedAs
    {
        return IsArrayWithSize::nonEmptyArray();
    }
}

if (! function_exists('emptyTraversable')) {
    /**
     * Returns true if traversable is empty.
     */
    function emptyTraversable(): IsEmptyTraversable
    {
        return IsEmptyTraversable::emptyTraversable();
    }
}

if (! function_exists('nonEmptyTraversable')) {
    /**
     * Returns true if traversable is not empty.
     */
    function nonEmptyTraversable(): IsEmptyTraversable
    {
        return IsEmptyTraversable::nonEmptyTraversable();
    }
}

if (! function_exists('traversableWithSize')) {
    /**
     * Does traversable size satisfy a given matcher?
     *
     * @param  mixed  $size
     */
    function traversableWithSize($size): IsTraversableWithSize
    {
        return IsTraversableWithSize::traversableWithSize($size);
    }
}

if (! function_exists('allOf')) {
    /**
     * Evaluates to true only if ALL of the passed in matchers evaluate to true.
     */
    function allOf(/* args... */): AllOf
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\AllOf', 'allOf'], $args);
    }
}

if (! function_exists('anyOf')) {
    /**
     * Evaluates to true if ANY of the passed in matchers evaluate to true.
     */
    function anyOf(/* args... */): AnyOf
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\AnyOf', 'anyOf'], $args);
    }
}

if (! function_exists('noneOf')) {
    /**
     * Evaluates to false if ANY of the passed in matchers evaluate to true.
     */
    function noneOf(/* args... */): IsNot
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\AnyOf', 'noneOf'], $args);
    }
}

if (! function_exists('both')) {
    /**
     * This is useful for fluently combining matchers that must both pass.
     * For example:
     * <pre>
     *   assertThat($string, both(containsString("a"))->andAlso(containsString("b")));
     * </pre>
     */
    function both(Hamcrest\Matcher $matcher): CombinableMatcher
    {
        return CombinableMatcher::both($matcher);
    }
}

if (! function_exists('either')) {
    /**
     * This is useful for fluently combining matchers where either may pass,
     * for example:
     * <pre>
     *   assertThat($string, either(containsString("a"))->orElse(containsString("b")));
     * </pre>
     */
    function either(Hamcrest\Matcher $matcher): CombinableMatcher
    {
        return CombinableMatcher::either($matcher);
    }
}

if (! function_exists('describedAs')) {
    /**
     * Wraps an existing matcher and overrides the description when it fails.
     */
    function describedAs(/* args... */): DescribedAs
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\DescribedAs', 'describedAs'], $args);
    }
}

if (! function_exists('everyItem')) {
    /**
     * @param  Hamcrest\Matcher  $itemMatcher
     *                                         A matcher to apply to every element in an array.
     * @return Every
     *               Evaluates to TRUE for a collection in which every item matches $itemMatcher
     */
    function everyItem(Hamcrest\Matcher $itemMatcher): Every
    {
        return Every::everyItem($itemMatcher);
    }
}

if (! function_exists('hasToString')) {
    /**
     * Creates a matcher that matches any examined object whose <code>toString</code> or
     * <code>__toString()</code> method returns a value equalTo the specified string.
     *
     * @param  mixed  $matcher
     */
    function hasToString($matcher): HasToString
    {
        return HasToString::hasToString($matcher);
    }
}

if (! function_exists('is')) {
    /**
     * Decorates another Matcher, retaining the behavior but allowing tests
     * to be slightly more expressive.
     *
     * For example:  assertThat($cheese, equalTo($smelly))
     *          vs.  assertThat($cheese, is(equalTo($smelly)))
     *
     * @param  mixed  $value
     */
    function is($value): Is
    {
        return Is::is($value);
    }
}

if (! function_exists('anything')) {
    /**
     * This matcher always evaluates to true.
     *
     * @param  string  $description  A meaningful string used when describing itself.
     */
    function anything(string $description = 'ANYTHING'): IsAnything
    {
        return IsAnything::anything($description);
    }
}

if (! function_exists('hasItem')) {
    /**
     * Test if the value is an array containing this matcher.
     *
     * Example:
     * <pre>
     * assertThat(array('a', 'b'), hasItem(equalTo('b')));
     * //Convenience defaults to equalTo()
     * assertThat(array('a', 'b'), hasItem('b'));
     * </pre>
     */
    function hasItem(/* args... */): IsCollectionContaining
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\IsCollectionContaining', 'hasItem'], $args);
    }
}

if (! function_exists('hasItems')) {
    /**
     * Test if the value is an array containing elements that match all of these
     * matchers.
     *
     * Example:
     * <pre>
     * assertThat(array('a', 'b', 'c'), hasItems(equalTo('a'), equalTo('b')));
     * </pre>
     */
    function hasItems(/* args... */): AllOf
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\IsCollectionContaining', 'hasItems'], $args);
    }
}

if (! function_exists('equalTo')) {
    /**
     * Is the value equal to another value, as tested by the use of the "=="
     * comparison operator?
     *
     * @param  mixed  $item
     */
    function equalTo($item): IsEqual
    {
        return IsEqual::equalTo($item);
    }
}

if (! function_exists('identicalTo')) {
    /**
     * Tests of the value is identical to $value as tested by the "===" operator.
     *
     * @param  mixed  $value
     */
    function identicalTo($value): IsIdentical
    {
        return IsIdentical::identicalTo($value);
    }
}

if (! function_exists('anInstanceOf')) {
    /**
     * Is the value an instance of a particular type?
     * This version assumes no relationship between the required type and
     * the signature of the method that sets it up, for example in
     * <code>assertThat($anObject, anInstanceOf('Thing'));</code>
     */
    function anInstanceOf(string $theClass): IsInstanceOf
    {
        return IsInstanceOf::anInstanceOf($theClass);
    }
}

if (! function_exists('any')) {
    /**
     * Is the value an instance of a particular type?
     * This version assumes no relationship between the required type and
     * the signature of the method that sets it up, for example in
     * <code>assertThat($anObject, anInstanceOf('Thing'));</code>
     */
    function any(string $theClass): IsInstanceOf
    {
        return IsInstanceOf::anInstanceOf($theClass);
    }
}

if (! function_exists('not')) {
    /**
     * Matches if value does not match $value.
     *
     * @param  mixed  $value
     */
    function not($value): IsNot
    {
        return IsNot::not($value);
    }
}

if (! function_exists('nullValue')) {
    /**
     * Matches if value is null.
     */
    function nullValue(): IsNull
    {
        return IsNull::nullValue();
    }
}

if (! function_exists('notNullValue')) {
    /**
     * Matches if value is not null.
     */
    function notNullValue(): IsNot
    {
        return IsNull::notNullValue();
    }
}

if (! function_exists('sameInstance')) {
    /**
     * Creates a new instance of IsSame.
     *
     * @param  mixed  $object
     *                         The predicate evaluates to true only when the argument is
     *                         this object.
     */
    function sameInstance($object): IsSame
    {
        return IsSame::sameInstance($object);
    }
}

if (! function_exists('typeOf')) {
    /**
     * Is the value a particular built-in type?
     */
    function typeOf(string $theType): IsTypeOf
    {
        return IsTypeOf::typeOf($theType);
    }
}

if (! function_exists('set')) {
    /**
     * Matches if value (class, object, or array) has named $property.
     *
     * @param  mixed  $property
     */
    function set($property): Set
    {
        return Set::set($property);
    }
}

if (! function_exists('notSet')) {
    /**
     * Matches if value (class, object, or array) does not have named $property.
     *
     * @param  mixed  $property
     */
    function notSet($property): Set
    {
        return Set::notSet($property);
    }
}

if (! function_exists('closeTo')) {
    /**
     * Matches if value is a number equal to $value within some range of
     * acceptable error $delta.
     *
     * @param  mixed  $value
     * @param  mixed  $delta
     */
    function closeTo($value, $delta): IsCloseTo
    {
        return IsCloseTo::closeTo($value, $delta);
    }
}

if (! function_exists('comparesEqualTo')) {
    /**
     * The value is not > $value, nor < $value.
     *
     * @param  mixed  $value
     */
    function comparesEqualTo($value): OrderingComparison
    {
        return OrderingComparison::comparesEqualTo($value);
    }
}

if (! function_exists('greaterThan')) {
    /**
     * The value is > $value.
     *
     * @param  mixed  $value
     */
    function greaterThan($value): OrderingComparison
    {
        return OrderingComparison::greaterThan($value);
    }
}

if (! function_exists('greaterThanOrEqualTo')) {
    /**
     * The value is >= $value.
     *
     * @param  mixed  $value
     */
    function greaterThanOrEqualTo($value): OrderingComparison
    {
        return OrderingComparison::greaterThanOrEqualTo($value);
    }
}

if (! function_exists('atLeast')) {
    /**
     * The value is >= $value.
     *
     * @param  mixed  $value
     */
    function atLeast($value): OrderingComparison
    {
        return OrderingComparison::greaterThanOrEqualTo($value);
    }
}

if (! function_exists('lessThan')) {
    /**
     * The value is < $value.
     *
     * @param  mixed  $value
     */
    function lessThan($value): OrderingComparison
    {
        return OrderingComparison::lessThan($value);
    }
}

if (! function_exists('lessThanOrEqualTo')) {
    /**
     * The value is <= $value.
     *
     * @param  mixed  $value
     */
    function lessThanOrEqualTo($value): OrderingComparison
    {
        return OrderingComparison::lessThanOrEqualTo($value);
    }
}

if (! function_exists('atMost')) {
    /**
     * The value is <= $value.
     *
     * @param  mixed  $value
     */
    function atMost($value): OrderingComparison
    {
        return OrderingComparison::lessThanOrEqualTo($value);
    }
}

if (! function_exists('isEmptyString')) {
    /**
     * Matches if value is a zero-length string.
     */
    function isEmptyString(): IsEmptyString
    {
        return IsEmptyString::isEmptyString();
    }
}

if (! function_exists('emptyString')) {
    /**
     * Matches if value is a zero-length string.
     */
    function emptyString(): IsEmptyString
    {
        return IsEmptyString::isEmptyString();
    }
}

if (! function_exists('isEmptyOrNullString')) {
    /**
     * Matches if value is null or a zero-length string.
     */
    function isEmptyOrNullString(): AnyOf
    {
        return IsEmptyString::isEmptyOrNullString();
    }
}

if (! function_exists('nullOrEmptyString')) {
    /**
     * Matches if value is null or a zero-length string.
     */
    function nullOrEmptyString(): AnyOf
    {
        return IsEmptyString::isEmptyOrNullString();
    }
}

if (! function_exists('isNonEmptyString')) {
    /**
     * Matches if value is a non-zero-length string.
     */
    function isNonEmptyString(): IsEmptyString
    {
        return IsEmptyString::isNonEmptyString();
    }
}

if (! function_exists('nonEmptyString')) {
    /**
     * Matches if value is a non-zero-length string.
     */
    function nonEmptyString(): IsEmptyString
    {
        return IsEmptyString::isNonEmptyString();
    }
}

if (! function_exists('equalToIgnoringCase')) {
    /**
     * Matches if value is a string equal to $string, regardless of the case.
     *
     * @param  mixed  $string
     */
    function equalToIgnoringCase($string): IsEqualIgnoringCase
    {
        return IsEqualIgnoringCase::equalToIgnoringCase($string);
    }
}

if (! function_exists('equalToIgnoringWhiteSpace')) {
    /**
     * Matches if value is a string equal to $string, regardless of whitespace.
     *
     * @param  mixed  $string
     */
    function equalToIgnoringWhiteSpace($string): IsEqualIgnoringWhiteSpace
    {
        return IsEqualIgnoringWhiteSpace::equalToIgnoringWhiteSpace($string);
    }
}

if (! function_exists('matchesPattern')) {
    /**
     * Matches if value is a string that matches regular expression $pattern.
     *
     * @param  mixed  $pattern
     */
    function matchesPattern($pattern): MatchesPattern
    {
        return MatchesPattern::matchesPattern($pattern);
    }
}

if (! function_exists('containsString')) {
    /**
     * Matches if value is a string that contains $substring.
     *
     * @param  mixed  $substring
     */
    function containsString($substring): StringContains
    {
        return StringContains::containsString($substring);
    }
}

if (! function_exists('containsStringIgnoringCase')) {
    /**
     * Matches if value is a string that contains $substring regardless of the case.
     *
     * @param  mixed  $substring
     */
    function containsStringIgnoringCase($substring): StringContainsIgnoringCase
    {
        return StringContainsIgnoringCase::containsStringIgnoringCase($substring);
    }
}

if (! function_exists('stringContainsInOrder')) {
    /**
     * Matches if value contains $substrings in a constrained order.
     */
    function stringContainsInOrder(/* args... */): StringContainsInOrder
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Text\StringContainsInOrder', 'stringContainsInOrder'], $args);
    }
}

if (! function_exists('endsWith')) {
    /**
     * Matches if value is a string that ends with $substring.
     *
     * @param  mixed  $substring
     */
    function endsWith($substring): StringEndsWith
    {
        return StringEndsWith::endsWith($substring);
    }
}

if (! function_exists('startsWith')) {
    /**
     * Matches if value is a string that starts with $substring.
     *
     * @param  mixed  $substring
     */
    function startsWith($substring): StringStartsWith
    {
        return StringStartsWith::startsWith($substring);
    }
}

if (! function_exists('arrayValue')) {
    /**
     * Is the value an array?
     */
    function arrayValue(): Hamcrest\Type\IsArray
    {
        return Hamcrest\Type\IsArray::arrayValue();
    }
}

if (! function_exists('booleanValue')) {
    /**
     * Is the value a boolean?
     */
    function booleanValue(): IsBoolean
    {
        return IsBoolean::booleanValue();
    }
}

if (! function_exists('boolValue')) {
    /**
     * Is the value a boolean?
     */
    function boolValue(): IsBoolean
    {
        return IsBoolean::booleanValue();
    }
}

if (! function_exists('callableValue')) {
    /**
     * Is the value callable?
     */
    function callableValue(): IsCallable
    {
        return IsCallable::callableValue();
    }
}

if (! function_exists('doubleValue')) {
    /**
     * Is the value a float/double?
     */
    function doubleValue(): IsDouble
    {
        return IsDouble::doubleValue();
    }
}

if (! function_exists('floatValue')) {
    /**
     * Is the value a float/double?
     */
    function floatValue(): IsDouble
    {
        return IsDouble::doubleValue();
    }
}

if (! function_exists('integerValue')) {
    /**
     * Is the value an integer?
     */
    function integerValue(): IsInteger
    {
        return IsInteger::integerValue();
    }
}

if (! function_exists('intValue')) {
    /**
     * Is the value an integer?
     */
    function intValue(): IsInteger
    {
        return IsInteger::integerValue();
    }
}

if (! function_exists('numericValue')) {
    /**
     * Is the value a numeric?
     */
    function numericValue(): IsNumeric
    {
        return IsNumeric::numericValue();
    }
}

if (! function_exists('objectValue')) {
    /**
     * Is the value an object?
     */
    function objectValue(): IsObject
    {
        return IsObject::objectValue();
    }
}

if (! function_exists('anObject')) {
    /**
     * Is the value an object?
     */
    function anObject(): IsObject
    {
        return IsObject::objectValue();
    }
}

if (! function_exists('resourceValue')) {
    /**
     * Is the value a resource?
     */
    function resourceValue(): IsResource
    {
        return IsResource::resourceValue();
    }
}

if (! function_exists('scalarValue')) {
    /**
     * Is the value a scalar (boolean, integer, double, or string)?
     */
    function scalarValue(): IsScalar
    {
        return IsScalar::scalarValue();
    }
}

if (! function_exists('stringValue')) {
    /**
     * Is the value a string?
     */
    function stringValue(): IsString
    {
        return IsString::stringValue();
    }
}

if (! function_exists('hasXPath')) {
    /**
     * Wraps <code>$matcher</code> with {@link Hamcrest\Core\IsEqual)
     * if it's not a matcher and the XPath in <code>count()</code>
     * if it's an integer.
     *
     * @param  null|Matcher|int|mixed  $matcher
     */
    function hasXPath(string $xpath, $matcher = null): HasXPath
    {
        return HasXPath::hasXPath($xpath, $matcher);
    }
}

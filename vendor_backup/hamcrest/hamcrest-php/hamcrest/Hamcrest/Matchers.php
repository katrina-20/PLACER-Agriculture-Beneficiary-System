<?php

/*
 Copyright (c) 2009-2010 hamcrest.org
 */

// This file is generated from the static method @factory doctags.

namespace Hamcrest;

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

/**
 * A series of static factories for all hamcrest matchers.
 */
class Matchers
{
    /**
     * Evaluates to true only if each $matcher[$i] is satisfied by $array[$i].
     */
    public static function anArray(/* args... */): IsArray
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Arrays\IsArray', 'anArray'], $args);
    }

    /**
     * Evaluates to true if any item in an array satisfies the given matcher.
     *
     * @param  mixed  $item  as a {@link Hamcrest\Matcher} or a value.
     */
    public static function hasItemInArray($item): IsArrayContaining
    {
        return IsArrayContaining::hasItemInArray($item);
    }

    /**
     * Evaluates to true if any item in an array satisfies the given matcher.
     *
     * @param  mixed  $item  as a {@link Hamcrest\Matcher} or a value.
     */
    public static function hasValue($item): IsArrayContaining
    {
        return IsArrayContaining::hasItemInArray($item);
    }

    /**
     * An array with elements that match the given matchers.
     */
    public static function arrayContainingInAnyOrder(/* args... */): IsArrayContainingInAnyOrder
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Arrays\IsArrayContainingInAnyOrder', 'arrayContainingInAnyOrder'], $args);
    }

    /**
     * An array with elements that match the given matchers.
     */
    public static function containsInAnyOrder(/* args... */): IsArrayContainingInAnyOrder
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Arrays\IsArrayContainingInAnyOrder', 'arrayContainingInAnyOrder'], $args);
    }

    /**
     * An array with elements that match the given matchers in the same order.
     */
    public static function arrayContaining(/* args... */): IsArrayContainingInOrder
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Arrays\IsArrayContainingInOrder', 'arrayContaining'], $args);
    }

    /**
     * An array with elements that match the given matchers in the same order.
     */
    public static function contains(/* args... */): IsArrayContainingInOrder
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Arrays\IsArrayContainingInOrder', 'arrayContaining'], $args);
    }

    /**
     * Evaluates to true if any key in an array matches the given matcher.
     *
     * @param  mixed  $key  as a {@link Hamcrest\Matcher} or a value.
     */
    public static function hasKeyInArray($key): IsArrayContainingKey
    {
        return IsArrayContainingKey::hasKeyInArray($key);
    }

    /**
     * Evaluates to true if any key in an array matches the given matcher.
     *
     * @param  mixed  $key  as a {@link Hamcrest\Matcher} or a value.
     */
    public static function hasKey($key): IsArrayContainingKey
    {
        return IsArrayContainingKey::hasKeyInArray($key);
    }

    /**
     * Test if an array has both an key and value in parity with each other.
     *
     * @param  mixed  $key
     * @param  mixed  $value
     */
    public static function hasKeyValuePair($key, $value): IsArrayContainingKeyValuePair
    {
        return IsArrayContainingKeyValuePair::hasKeyValuePair($key, $value);
    }

    /**
     * Test if an array has both an key and value in parity with each other.
     *
     * @param  mixed  $key
     * @param  mixed  $value
     */
    public static function hasEntry($key, $value): IsArrayContainingKeyValuePair
    {
        return IsArrayContainingKeyValuePair::hasKeyValuePair($key, $value);
    }

    /**
     * Does array size satisfy a given matcher?
     *
     * @param  Matcher|int  $size  as a {@link Hamcrest\Matcher} or a value.
     */
    public static function arrayWithSize($size): IsArrayWithSize
    {
        return IsArrayWithSize::arrayWithSize($size);
    }

    /**
     * Matches an empty array.
     */
    public static function emptyArray(): DescribedAs
    {
        return IsArrayWithSize::emptyArray();
    }

    /**
     * Matches an empty array.
     */
    public static function nonEmptyArray(): DescribedAs
    {
        return IsArrayWithSize::nonEmptyArray();
    }

    /**
     * Returns true if traversable is empty.
     */
    public static function emptyTraversable(): IsEmptyTraversable
    {
        return IsEmptyTraversable::emptyTraversable();
    }

    /**
     * Returns true if traversable is not empty.
     */
    public static function nonEmptyTraversable(): IsEmptyTraversable
    {
        return IsEmptyTraversable::nonEmptyTraversable();
    }

    /**
     * Does traversable size satisfy a given matcher?
     *
     * @param  mixed  $size
     */
    public static function traversableWithSize($size): IsTraversableWithSize
    {
        return IsTraversableWithSize::traversableWithSize($size);
    }

    /**
     * Evaluates to true only if ALL of the passed in matchers evaluate to true.
     */
    public static function allOf(/* args... */): AllOf
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\AllOf', 'allOf'], $args);
    }

    /**
     * Evaluates to true if ANY of the passed in matchers evaluate to true.
     */
    public static function anyOf(/* args... */): AnyOf
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\AnyOf', 'anyOf'], $args);
    }

    /**
     * Evaluates to false if ANY of the passed in matchers evaluate to true.
     */
    public static function noneOf(/* args... */): IsNot
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\AnyOf', 'noneOf'], $args);
    }

    /**
     * This is useful for fluently combining matchers that must both pass.
     * For example:
     * <pre>
     *   assertThat($string, both(containsString("a"))->andAlso(containsString("b")));
     * </pre>
     */
    public static function both(Matcher $matcher): CombinableMatcher
    {
        return CombinableMatcher::both($matcher);
    }

    /**
     * This is useful for fluently combining matchers where either may pass,
     * for example:
     * <pre>
     *   assertThat($string, either(containsString("a"))->orElse(containsString("b")));
     * </pre>
     */
    public static function either(Matcher $matcher): CombinableMatcher
    {
        return CombinableMatcher::either($matcher);
    }

    /**
     * Wraps an existing matcher and overrides the description when it fails.
     */
    public static function describedAs(/* args... */): DescribedAs
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\DescribedAs', 'describedAs'], $args);
    }

    /**
     * @param  Matcher  $itemMatcher
     *                                A matcher to apply to every element in an array.
     * @return Every
     *               Evaluates to TRUE for a collection in which every item matches $itemMatcher
     */
    public static function everyItem(Matcher $itemMatcher): Every
    {
        return Every::everyItem($itemMatcher);
    }

    /**
     * Creates a matcher that matches any examined object whose <code>toString</code> or
     * <code>__toString()</code> method returns a value equalTo the specified string.
     *
     * @param  mixed  $matcher
     */
    public static function hasToString($matcher): HasToString
    {
        return HasToString::hasToString($matcher);
    }

    /**
     * Decorates another Matcher, retaining the behavior but allowing tests
     * to be slightly more expressive.
     *
     * For example:  assertThat($cheese, equalTo($smelly))
     *          vs.  assertThat($cheese, is(equalTo($smelly)))
     *
     * @param  mixed  $value
     */
    public static function is($value): Is
    {
        return Is::is($value);
    }

    /**
     * This matcher always evaluates to true.
     *
     * @param  string  $description  A meaningful string used when describing itself.
     */
    public static function anything(string $description = 'ANYTHING'): IsAnything
    {
        return IsAnything::anything($description);
    }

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
    public static function hasItem(/* args... */): IsCollectionContaining
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\IsCollectionContaining', 'hasItem'], $args);
    }

    /**
     * Test if the value is an array containing elements that match all of these
     * matchers.
     *
     * Example:
     * <pre>
     * assertThat(array('a', 'b', 'c'), hasItems(equalTo('a'), equalTo('b')));
     * </pre>
     */
    public static function hasItems(/* args... */): AllOf
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Core\IsCollectionContaining', 'hasItems'], $args);
    }

    /**
     * Is the value equal to another value, as tested by the use of the "=="
     * comparison operator?
     *
     * @param  mixed  $item
     */
    public static function equalTo($item): IsEqual
    {
        return IsEqual::equalTo($item);
    }

    /**
     * Tests of the value is identical to $value as tested by the "===" operator.
     *
     * @param  mixed  $value
     */
    public static function identicalTo($value): IsIdentical
    {
        return IsIdentical::identicalTo($value);
    }

    /**
     * Is the value an instance of a particular type?
     * This version assumes no relationship between the required type and
     * the signature of the method that sets it up, for example in
     * <code>assertThat($anObject, anInstanceOf('Thing'));</code>
     */
    public static function anInstanceOf(string $theClass): IsInstanceOf
    {
        return IsInstanceOf::anInstanceOf($theClass);
    }

    /**
     * Is the value an instance of a particular type?
     * This version assumes no relationship between the required type and
     * the signature of the method that sets it up, for example in
     * <code>assertThat($anObject, anInstanceOf('Thing'));</code>
     */
    public static function any(string $theClass): IsInstanceOf
    {
        return IsInstanceOf::anInstanceOf($theClass);
    }

    /**
     * Matches if value does not match $value.
     *
     * @param  mixed  $value
     */
    public static function not($value): IsNot
    {
        return IsNot::not($value);
    }

    /**
     * Matches if value is null.
     */
    public static function nullValue(): IsNull
    {
        return IsNull::nullValue();
    }

    /**
     * Matches if value is not null.
     */
    public static function notNullValue(): IsNot
    {
        return IsNull::notNullValue();
    }

    /**
     * Creates a new instance of IsSame.
     *
     * @param  mixed  $object
     *                         The predicate evaluates to true only when the argument is
     *                         this object.
     */
    public static function sameInstance($object): IsSame
    {
        return IsSame::sameInstance($object);
    }

    /**
     * Is the value a particular built-in type?
     */
    public static function typeOf(string $theType): IsTypeOf
    {
        return IsTypeOf::typeOf($theType);
    }

    /**
     * Matches if value (class, object, or array) has named $property.
     *
     * @param  mixed  $property
     */
    public static function set($property): Set
    {
        return Set::set($property);
    }

    /**
     * Matches if value (class, object, or array) does not have named $property.
     *
     * @param  mixed  $property
     */
    public static function notSet($property): Set
    {
        return Set::notSet($property);
    }

    /**
     * Matches if value is a number equal to $value within some range of
     * acceptable error $delta.
     *
     * @param  mixed  $value
     * @param  mixed  $delta
     */
    public static function closeTo($value, $delta): IsCloseTo
    {
        return IsCloseTo::closeTo($value, $delta);
    }

    /**
     * The value is not > $value, nor < $value.
     *
     * @param  mixed  $value
     */
    public static function comparesEqualTo($value): OrderingComparison
    {
        return OrderingComparison::comparesEqualTo($value);
    }

    /**
     * The value is > $value.
     *
     * @param  mixed  $value
     */
    public static function greaterThan($value): OrderingComparison
    {
        return OrderingComparison::greaterThan($value);
    }

    /**
     * The value is >= $value.
     *
     * @param  mixed  $value
     */
    public static function greaterThanOrEqualTo($value): OrderingComparison
    {
        return OrderingComparison::greaterThanOrEqualTo($value);
    }

    /**
     * The value is >= $value.
     *
     * @param  mixed  $value
     */
    public static function atLeast($value): OrderingComparison
    {
        return OrderingComparison::greaterThanOrEqualTo($value);
    }

    /**
     * The value is < $value.
     *
     * @param  mixed  $value
     */
    public static function lessThan($value): OrderingComparison
    {
        return OrderingComparison::lessThan($value);
    }

    /**
     * The value is <= $value.
     *
     * @param  mixed  $value
     */
    public static function lessThanOrEqualTo($value): OrderingComparison
    {
        return OrderingComparison::lessThanOrEqualTo($value);
    }

    /**
     * The value is <= $value.
     *
     * @param  mixed  $value
     */
    public static function atMost($value): OrderingComparison
    {
        return OrderingComparison::lessThanOrEqualTo($value);
    }

    /**
     * Matches if value is a zero-length string.
     */
    public static function isEmptyString(): IsEmptyString
    {
        return IsEmptyString::isEmptyString();
    }

    /**
     * Matches if value is a zero-length string.
     */
    public static function emptyString(): IsEmptyString
    {
        return IsEmptyString::isEmptyString();
    }

    /**
     * Matches if value is null or a zero-length string.
     */
    public static function isEmptyOrNullString(): AnyOf
    {
        return IsEmptyString::isEmptyOrNullString();
    }

    /**
     * Matches if value is null or a zero-length string.
     */
    public static function nullOrEmptyString(): AnyOf
    {
        return IsEmptyString::isEmptyOrNullString();
    }

    /**
     * Matches if value is a non-zero-length string.
     */
    public static function isNonEmptyString(): IsEmptyString
    {
        return IsEmptyString::isNonEmptyString();
    }

    /**
     * Matches if value is a non-zero-length string.
     */
    public static function nonEmptyString(): IsEmptyString
    {
        return IsEmptyString::isNonEmptyString();
    }

    /**
     * Matches if value is a string equal to $string, regardless of the case.
     *
     * @param  mixed  $string
     */
    public static function equalToIgnoringCase($string): IsEqualIgnoringCase
    {
        return IsEqualIgnoringCase::equalToIgnoringCase($string);
    }

    /**
     * Matches if value is a string equal to $string, regardless of whitespace.
     *
     * @param  mixed  $string
     */
    public static function equalToIgnoringWhiteSpace($string): IsEqualIgnoringWhiteSpace
    {
        return IsEqualIgnoringWhiteSpace::equalToIgnoringWhiteSpace($string);
    }

    /**
     * Matches if value is a string that matches regular expression $pattern.
     *
     * @param  mixed  $pattern
     */
    public static function matchesPattern($pattern): MatchesPattern
    {
        return MatchesPattern::matchesPattern($pattern);
    }

    /**
     * Matches if value is a string that contains $substring.
     *
     * @param  mixed  $substring
     */
    public static function containsString($substring): StringContains
    {
        return StringContains::containsString($substring);
    }

    /**
     * Matches if value is a string that contains $substring regardless of the case.
     *
     * @param  mixed  $substring
     */
    public static function containsStringIgnoringCase($substring): StringContainsIgnoringCase
    {
        return StringContainsIgnoringCase::containsStringIgnoringCase($substring);
    }

    /**
     * Matches if value contains $substrings in a constrained order.
     */
    public static function stringContainsInOrder(/* args... */): StringContainsInOrder
    {
        $args = func_get_args();

        return call_user_func_array(['\Hamcrest\Text\StringContainsInOrder', 'stringContainsInOrder'], $args);
    }

    /**
     * Matches if value is a string that ends with $substring.
     *
     * @param  mixed  $substring
     */
    public static function endsWith($substring): StringEndsWith
    {
        return StringEndsWith::endsWith($substring);
    }

    /**
     * Matches if value is a string that starts with $substring.
     *
     * @param  mixed  $substring
     */
    public static function startsWith($substring): StringStartsWith
    {
        return StringStartsWith::startsWith($substring);
    }

    /**
     * Is the value an array?
     */
    public static function arrayValue(): Type\IsArray
    {
        return Type\IsArray::arrayValue();
    }

    /**
     * Is the value a boolean?
     */
    public static function booleanValue(): IsBoolean
    {
        return IsBoolean::booleanValue();
    }

    /**
     * Is the value a boolean?
     */
    public static function boolValue(): IsBoolean
    {
        return IsBoolean::booleanValue();
    }

    /**
     * Is the value callable?
     */
    public static function callableValue(): IsCallable
    {
        return IsCallable::callableValue();
    }

    /**
     * Is the value a float/double?
     */
    public static function doubleValue(): IsDouble
    {
        return IsDouble::doubleValue();
    }

    /**
     * Is the value a float/double?
     */
    public static function floatValue(): IsDouble
    {
        return IsDouble::doubleValue();
    }

    /**
     * Is the value an integer?
     */
    public static function integerValue(): IsInteger
    {
        return IsInteger::integerValue();
    }

    /**
     * Is the value an integer?
     */
    public static function intValue(): IsInteger
    {
        return IsInteger::integerValue();
    }

    /**
     * Is the value a numeric?
     */
    public static function numericValue(): IsNumeric
    {
        return IsNumeric::numericValue();
    }

    /**
     * Is the value an object?
     */
    public static function objectValue(): IsObject
    {
        return IsObject::objectValue();
    }

    /**
     * Is the value an object?
     */
    public static function anObject(): IsObject
    {
        return IsObject::objectValue();
    }

    /**
     * Is the value a resource?
     */
    public static function resourceValue(): IsResource
    {
        return IsResource::resourceValue();
    }

    /**
     * Is the value a scalar (boolean, integer, double, or string)?
     */
    public static function scalarValue(): IsScalar
    {
        return IsScalar::scalarValue();
    }

    /**
     * Is the value a string?
     */
    public static function stringValue(): IsString
    {
        return IsString::stringValue();
    }

    /**
     * Wraps <code>$matcher</code> with {@link Hamcrest\Core\IsEqual)
     * if it's not a matcher and the XPath in <code>count()</code>
     * if it's an integer.
     *
     * @param  null|Matcher|int|mixed  $matcher
     */
    public static function hasXPath(string $xpath, $matcher = null): HasXPath
    {
        return HasXPath::hasXPath($xpath, $matcher);
    }
}

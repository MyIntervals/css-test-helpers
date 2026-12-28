# CSS Test Helpers &ndash; addon for PHPUnit

[![License](https://poser.pugx.org/pelago/css-test-helpers/license.svg)](https://packagist.org/packages/pelago/css-test-helpers)
[![Build Status](https://github.com/MyIntervals/css-test-helpers/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/MyIntervals/css-test-helpers/actions)
[![Coverage Status](https://coveralls.io/repos/github/MyIntervals/css-test-helpers/badge.svg?branch=main)](https://coveralls.io/github/MyIntervals/css-test-helpers?branch=main)

This library provides functionality to assist with unit tests asserting that
some CSS is functionally equivalent to some other, regardless of whitespace
differences.

E.g. (in a selector) `p > a` is equivalent to `p>a` but `p a` is not equivalent
to `pa`.

More details will be added here in due course.

## Maintainers

* [Oliver Klee](https://github.com/oliverklee)
* [Jake Hotson](https://github.com/JakeQZ)

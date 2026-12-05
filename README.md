# Silverstripe bookings module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-bookings.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-bookings)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-bookings/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-bookings/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-bookings/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-bookings?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/bookings/version)](https://packagist.org/packages/sunnysideup/bookings)
[![License](https://poser.pugx.org/sunnysideup/bookings/license)](https://packagist.org/packages/sunnysideup/bookings)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/bookings/d/monthly)](https://packagist.org/packages/sunnysideup/bookings)


## TL;DR

 - To be completed

### Outstanding issues (Silverstripe 6 review)
- src/Tasks/*.php: tasks still use echo / DB::alteration_message instead of PolyOutput; test output and links (MontlyTourReportLinks, YearlyTourReportLinks) against new commandName URLs - minor.
- composer.json: sunnysideup/* dependencies on dev-main; SS6 compatibility not verified - minor.


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/bookings
```

### Configuration



In the `_config` folder you will find the `bookings.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `bookings.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).

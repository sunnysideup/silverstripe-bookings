<?php

namespace Sunnysideup\Bookings\Reports;

use SilverStripe\Control\Director;
use SilverStripe\Forms\GridField\GridFieldButtonRow;
use SilverStripe\Forms\GridField\GridFieldExportButton;
use SilverStripe\Forms\GridField\GridFieldPrintButton;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\ORM\ArrayList
  * NEW: SilverStripe\Model\List\ArrayList ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\ORM\ArrayList - renamed to ArrayList. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Model\List\ArrayList;
use SilverStripe\ORM\DB;
use SilverStripe\Reports\Report;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\View\ArrayData
  * NEW: SilverStripe\Model\Data\ArrayData ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\View\ArrayData - renamed to ArrayData. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Model\Data\ArrayData;
use SilverStripe\ORM\Queries\SQLSelect;
use Sunnysideup\Bookings\Tasks\YearlyTourReport;

class YearlyTourReportLinks extends Report
{
    /**
     * {@inheritDoc}
     */
    public function title()
    {
        return _t(__CLASS__ . '.Title', 'Yearly Tour Reports');
    }

    /**
     * {@inheritDoc}
     */
    public function sourceRecords($params = [], $sort = null, $limit = null): ArrayList
    {
        $years = [];

        $sql = 'SELECT YEAR("Date") AS Year from Booking GROUP BY YEAR("Date");';
        $rows = DB::query($sql);

        foreach ($rows as $row) {
            $years[] = $row['Year'];
        }

        rsort($years);

        $output = ArrayList::create();

        if (!empty($years)) {
            foreach ($years as $year) {
                $output->push(ArrayData::create([
                    'Year' => $year,
                    'SendMail' => rand(1, 999),
                ]));
            }
        }

        return $output;
    }

    /**
     * {@inheritDoc}
     */
    public function columns()
    {
        $baseURL =
            YearlyTourReport::singleton()->Link() .
            '?action=%s&year=%s';

        return [
            'Year' => [
                'title' => _t(__CLASS__ . '.Year', 'Year'),
                'formatting' => function ($value, $item) use ($baseURL) {
                    return sprintf(
                        '<a class="grid-field__link" href="%s" target="_blank">View %s report</a>',
                        sprintf($baseURL, 'view', $item->Year),
                        $item->Year
                    );
                },
            ],
            'SendMail' => [
                'title' => _t(__CLASS__ . '.SendMail', 'Send mail'),
                'formatting' => function ($value, $item) use ($baseURL) {
                    return sprintf(
                        '<a class="grid-field__link" href="%s" target="_blank">%s</a>',
                        sprintf($baseURL, 'email', $item->Year),
                        'Send'
                    );
                },
            ],
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function getReportField()
    {
        $field = parent::getReportField();

        $field->getConfig()->removeComponentsByType([
            GridFieldExportButton::class,
            GridFieldPrintButton::class,
            GridFieldButtonRow::class,
        ]);

        return $field;
    }
}

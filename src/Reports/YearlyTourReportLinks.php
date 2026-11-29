<?php

namespace Sunnysideup\Bookings\Reports;

use SilverStripe\Forms\GridField\GridFieldButtonRow;
use SilverStripe\Forms\GridField\GridFieldExportButton;
use SilverStripe\Forms\GridField\GridFieldPrintButton;

use SilverStripe\Model\List\ArrayList;
use SilverStripe\ORM\DB;
use SilverStripe\Reports\Report;

use SilverStripe\Model\Data\ArrayData;
use Sunnysideup\Bookings\Tasks\YearlyTourReport;

class YearlyTourReportLinks extends Report
{
    /**
     * {@inheritDoc}
     */
    public function title()
    {
        return _t(self::class . '.Title', 'Yearly Tour Reports');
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

        if ($years !== []) {
            foreach ($years as $year) {
                $output->push(ArrayData::create([
                    'Year' => $year,
                    'SendMail' => random_int(1, 999),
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
                'title' => _t(self::class . '.Year', 'Year'),
                'formatting' => fn($value, $item) => sprintf(
                    '<a class="grid-field__link" href="%s" target="_blank">View %s report</a>',
                    sprintf($baseURL, 'view', $item->Year),
                    $item->Year
                ),
            ],
            'SendMail' => [
                'title' => _t(self::class . '.SendMail', 'Send mail'),
                'formatting' => fn($value, $item) => sprintf(
                    '<a class="grid-field__link" href="%s" target="_blank">%s</a>',
                    sprintf($baseURL, 'email', $item->Year),
                    'Send'
                ),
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

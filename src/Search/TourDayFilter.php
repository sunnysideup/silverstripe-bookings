<?php

declare(strict_types=1);

namespace Sunnysideup\Bookings\Search;

use SilverStripe\ORM\DataQuery;
use SilverStripe\ORM\Filters\ExactMatchFilter;

class TourDayFilter extends ExactMatchFilter
{
    /**
     * @return DataQuery
     */
    public function apply(DataQuery $query)
    {
        $value = (int) $this->getValue();
        if ($value) {
            $query->where('DAYOFWEEK("Date") = ' . $value . '');
        }

        return $query;
    }
}

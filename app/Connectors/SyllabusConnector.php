<?php

namespace App\Connectors;

class SyllabusConnector extends Connector
{
    public $remoteTable = 'syllabuses';
    public $localTable = 'syllabuses';
    public $remotePrimaryKey = 'syllabus_id';

    public function modifyQuery($query)
    {

        return $query->whereNotIn('course_id', [961, 1253, 1254, 1257, 1302, 1310, 1313, 1317, 1320, 1377, 1410, 1418, 1449, 1456, 1457, 1468, 1482, 1492, 1493, 1519, 1520, 1521, 1550, 1559, 1576, 1577, 1578, 1579, 1580, 1582, 1593, 1602, 1612, 1625, 1626, 1627, 1628, 1629, 1630, 1678, 1759, 1760, 1819, 1846, 1849, 1883, 1884, 1926, 1927, 1928, 1930, 1933, 1934, 1976, 2007, 2008, 2009, 2011, 2013, 2017, 2033, 2034, 2038, 2055, 2056, 2065, 2111, 2115, 2122, 2138, 2139, 2140, 2141, 2142, 2143, 2175, 2183, 2238, 2261, 2265, 2420, 2424, 2471, 2475, 2487, 2508, 2510, 2513, 2514, 2515, 2516, 2517, 2518, 2519, 2521, 2596, 2614, 2697]);
    }

    public function columnMap()
    {
        return [
            'syllabus_id' => 'id',
            'semester_id' => 'semester_id',
            'course_id' => 'course_id',
            'section_order' => 'section_order',
            'course_desc' => 'course_desc',
            'course_objective' => 'course_objective',
            'syllabus_lang_id' => 'syllabus_lang_id',
            'basic_concepts' => 'basic_concepts',
            'lecturer_notes' => 'lecturer_notes',
            'is_locked' => $this->zeroIsFalse('is_locked'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}

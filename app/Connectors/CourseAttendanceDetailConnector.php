<?php

namespace App\Connectors;

class CourseAttendanceDetailConnector extends Connector
{
    protected $orderBy = 'attendance_detail_id';

    public function modifyQuery($query)
    {
        // $deletedAttendanceIds = \DB::connection(env('CONNECTOR_CONNECTION'))->table('course_attendances')->where('deletedflag', 1)->pluck('attendance_id')->toArray();
        // $deletedAttendanceDetailsIds1 = \DB::connection(env('CONNECTOR_CONNECTION'))->table('course_attendance_details')->where('deletedflag', 1)->pluck('attendance_detail_id')->toArray();
        // $deletedAttendanceDetailsIds = \DB::connection(env('CONNECTOR_CONNECTION'))
            // ->table('course_attendance_details')
            // ->whereNull('attendance_detail_uuid')
            // ->orWhereNull('attendance_uuid')
            // ->pluck('attendance_detail_id')
            // ->toArray();
        // $deletedAttendanceDetailsIds3 = \DB::connection(env('CONNECTOR_CONNECTION'))->table('course_attendance_details')->whereNull('attendance_detail_uuid')->pluck('attendance_detail_id')->toArray();
        // $deletedAttendanceDetailsIds4 = \DB::connection(env('CONNECTOR_CONNECTION'))->table('course_attendance_details')->whereIn('attendance_id', $deletedAttendanceIds)->pluck('attendance_detail_id')->toArray();

        // $mergedDeletedAttendances = array_merge($deletedAttendanceDetailsIds2, $deletedAttendanceDetailsIds3);
        
        // dd(count($mergedDeletedAttendances));
        return $query
            ->whereNotNull('attendance_detail_uuid')
            ->whereNotNull('attendance_uuid');
            //, $deletedAttendanceDetailsIds); //$mergedDeletedAttendances);
    }

    public function columnMap()
    {
        return [
            'attendance_detail_uuid' => 'id',
            'attendance_detail_id' => 'old_id',
            'attendance_uuid' => 'attendance_id',
            'hour_order' => 'hour_order',
            'hour_type' => 'hour_type',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}

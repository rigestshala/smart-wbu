<?php

namespace App\Connectors;

class BookLendingConnector extends Connector
{

    public $remoteTable = 'lib_holdings';
    public $localTable = 'book_lendings';
    public $remotePrimaryKey = 'lib_holding_id';

    public function columnMap()
    {
        return [
            'lib_holding_id' => 'id',
            'lib_internal_id' => 'borrower_id',
            'lib_user_type' => $this->oneIsPersonnel('user_type'),
            'lib_person_name' => 'person_name',
            'lib_inventory_id' => 'inventory_id',
            'lib_book_title' => 'book_title',
            'lib_book_author' => 'book_author',
            'lib_date_taken' => 'date_taken',
            'lib_date_return' => 'date_return',
            'status' => $this->oneIsTaken('status'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'is_notified' => $this->zeroIsFalse('is_notified'),
            'lib_date_last_notify' => 'date_last_notified',
            'lib_notification_count' => 'notification_count',
            'lib_inventory_no' => 'inventory_no',
            'user_variety' => 'user_variety',
        ];
    }
}

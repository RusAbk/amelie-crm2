<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImportedFromMondayToActivities extends Migration
{
    public function up()
    {
        $fields = [
            'imported_from_monday' => [
                'type' => 'BOOLEAN',
                'null' => false,
                'default' => false,
                'after' => 'content',
            ],
        ];
        $this->forge->addColumn('activities', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('activities', 'imported_from_monday');
    }
}

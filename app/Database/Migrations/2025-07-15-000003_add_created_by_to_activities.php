<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCreatedByToActivities extends Migration
{
    public function up()
    {
        $fields = [
            'created_by' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'imported_from_monday',
            ],
        ];
        $this->forge->addColumn('activities', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('activities', 'created_by');
    }
}

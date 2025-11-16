<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class StudentMark extends Migration
{
   public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [ 
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'Department' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'tamil' => [
                'type'       => 'INT',
                'constraint' => 3,
            ],
            'english' => [
                'type' => 'INT',
                'constraint' => 3,
            ],
            'maths' => [
                'type' => 'INT',
                'constraint' => 3,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);

        
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('student_marks');
    }

    public function down()
    {
        $this->forge->dropTable('student_marks');
    }
}

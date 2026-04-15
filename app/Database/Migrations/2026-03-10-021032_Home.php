<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Home extends Migration
{
	public function up()
	{
		// Membuat kolom/field untuk tabel home
		$this->forge->addField([
			'id'          => [
				'type'           => 'INT',
				'constraint'     => 5,
				'unsigned'       => true,
				'auto_increment' => true
			],
			'titlehome'       => [
				'type'           => 'VARCHAR',
				'constraint'     => '255'
			],
			'authorhome'      => [
				'type'           => 'VARCHAR',
				'constraint'     => 100,
				'default'        => 'John Doe',
			],
			'contenthome' => [
				'type'           => 'TEXT',
				'null'           => true,
			],
			'statushome'      => [
				'type'           => 'ENUM',
				'constraint'     => ['published', 'draft'],
				'default'        => 'draft',
			],
			'created_at DATETIME DEFAULT CURRENT_TIMESTAMP'
		]);

		// Membuat primary key
		$this->forge->addKey('id', TRUE);

		// Membuat tabel home
		$this->forge->createTable('home', TRUE);
	}

	//---------------------

	public function down()
	{
		// menghapus tabel home
		$this->forge->dropTable('home');
	}
}
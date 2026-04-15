<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterHome extends Migration
{
	public function up()
	{
		$this->forge->addColumn('home', [
			'slughome VARCHAR(100) UNIQUE'
		]);
	}

	//--------------------------------------------------------

	public function down()
	{
		$this->forge->dropColumn('home', 'slughome');
	}
}
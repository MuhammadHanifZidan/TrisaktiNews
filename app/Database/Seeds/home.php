<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Home extends Seeder
{
	public function run()
	{
		// membuat data
		$home_data = [
			[
				'title' => 'Selamat datang di Codeigniter',
				'slug'  => 'codeigniter-intro',
				'content' => 'Pengenalan Codeigniter untuk Pemula.'
			],
			[
				'title' => 'Hello World',
				'slug' => 'hello-world',
				'content' => 'Hello World, ini contoh artikel'
			],
			[
				'title' => 'Meetup komunitas Codeigniter Indonesia',
				'slug'	=> 'codeigniter-meetup',
				'content' => 'Seru sekali meetup perdana komunitas codeigniter..'
			]
		];

		foreach($home_data as $data){
			// insert semua data ke tabel
			$this->db->table('home')->insert($data);
		}

	}
}
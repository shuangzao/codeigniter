<?php

class Field_data_test extends CI_TestCase {

	/**
	 * @var object Database/Query Builder holder
	 */
	protected $db;

	/**
	 * @var object Forge holder
	 */
	protected $forge;

	public function set_up()
	{
		$this->db = Mock_Database_Schema_Skeleton::init(DB_DRIVER);
		$this->forge = Mock_Database_Schema_Skeleton::$forge;
	}

	// ------------------------------------------------------------------------

	public function tear_down()
	{
		$this->forge->drop_table('field_data_test', TRUE);
	}

	// ------------------------------------------------------------------------

	public function test_field_data_is_nullable()
	{
		$this->forge->drop_table('field_data_test', TRUE);
		$this->forge->add_field(array(
			'required_name' => array(
				'type' => 'VARCHAR',
				'constraint' => 40,
				'null' => FALSE
			),
			'optional_name' => array(
				'type' => 'VARCHAR',
				'constraint' => 40,
				'null' => TRUE
			)
		));
		$this->forge->create_table('field_data_test') OR show_error('Unable to create the `field_data_test` table');

		$fields = array();
		foreach ($this->db->field_data('field_data_test') as $field)
		{
			$fields[strtolower($field->name)] = $field;
		}

		$this->assertArrayHasKey('required_name', $fields);
		$this->assertArrayHasKey('optional_name', $fields);

		$this->assertTrue(property_exists($fields['required_name'], 'is_nullable'));
		$this->assertTrue(property_exists($fields['optional_name'], 'is_nullable'));
		$this->assertEquals(0, $fields['required_name']->is_nullable);
		$this->assertEquals(1, $fields['optional_name']->is_nullable);
	}

}

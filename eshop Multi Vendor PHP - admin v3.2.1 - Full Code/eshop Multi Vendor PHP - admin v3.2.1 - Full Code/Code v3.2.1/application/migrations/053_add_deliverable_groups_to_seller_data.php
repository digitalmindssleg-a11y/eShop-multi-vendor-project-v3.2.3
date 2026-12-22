<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Migration_add_deliverable_groups_to_seller_data extends CI_Migration
{
    public function up()
    {
        $fields = array(
            'deliverable_zipcodes_group_ids' => array(
                'type' => 'TEXT',
                'null' => TRUE,
                'after' => 'deliverable_zipcode_type'
            ),
            'deliverable_cities_group_ids' => array(
                'type' => 'TEXT',
                'null' => TRUE,
                'after' => 'deliverable_city_type'
            ),
             'zipcode_delivery_method' => array(
                'type' => 'TINYINT',
                'constraint' => '1',
                'default' => '0',
                'comment' => '0: Individual, 1: Group',
                'after' => 'deliverable_zipcodes_group_ids'
            ),
            'city_delivery_method' => array(
                'type' => 'TINYINT',
                'constraint' => '1',
                'default' => '0',
                'comment' => '0: Individual, 1: Group',
                'after' => 'deliverable_cities_group_ids'
            ),
        );
        $this->dbforge->add_column('seller_data', $fields);
    }
    public function down()
    {
        $this->dbforge->drop_column('seller_data', 'deliverable_zipcodes_group_ids');
        $this->dbforge->drop_column('seller_data', 'deliverable_cities_group_ids');
        $this->dbforge->drop_column('seller_data', 'zipcode_delivery_method');
        $this->dbforge->drop_column('seller_data', 'city_delivery_method');
    }
}

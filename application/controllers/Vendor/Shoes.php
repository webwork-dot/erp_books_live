<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Shoes Controller
 *
 * School-scoped shoes catalog — same form/data model as uniforms
 * (erp_uniforms.product_kind = shoe), including shared size charts.
 */
require_once APPPATH . 'controllers/Vendor/Uniforms.php';

class Shoes extends Uniforms
{
	protected $product_kind = 'shoe';
	protected $route_base = 'products/shoes';
	protected $entity_singular = 'Shoe';
	protected $entity_plural = 'Shoes';
	protected $feature_slug = 'shoes';
	protected $unified_type = 'shoe';
}

<?php
/**
 * 点餐小程序模块定义
 *
 * @author cmszs
 * @url 
 */
defined('IN_IA') or exit('Access Denied');

class Deam_foodModule extends WeModule {
	public function welcomeDisplay(){
		header('Location:'.url('site/entry',array('m'=>'deam_food','do'=>'store')));
	}
}
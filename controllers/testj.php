<?php
defined('_JEXEC') or die;


use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;


class RegnControllerTestj extends BaseController
{


    function test()
    {
        $app = Factory::getApplication();
        echo "testj controller";
        $app->close(); // IMPORTANT for AJAX
    }
}

<?php
/**
 * @package 	CG Hide Meta
 * @copyright 	(c) 2026 www.conseilgouz.com
 * @license		GNU/GPL, https://www.gnu.org/licenses/gpl-3.0.html
 *
 */
namespace Conseilgouz\Plugin\System\CGHideMeta\Extension;

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;
use Joomla\Event\SubscriberInterface;

final class Cghidemeta extends CMSPlugin implements SubscriberInterface
{
    /**
     * Returns an array of events this subscriber will listen to.
     *
     * @return  array
     *
     * @since   5.0.0
     */
    public static function getSubscribedEvents(): array
    {
        return ['onAfterDispatch' => 'onAfterDispatch'
                ];
    }
    
    function onAfterDispatch($event)
    {
		$doc = Factory::getApplication()->getDocument();
		$doc->setGenerator(''); // 	hide the meta tag generator for website 
		header_remove('X-Powered-By');
		header('X-Content-Type-Options: nosniff');
	}
}
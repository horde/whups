<?php

use Horde\Util\Util;

/**
 * Copyright 2002-2026 Horde LLC (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (BSD). If you
 * did not receive this file, see http://www.horde.org/licenses/bsdl.php.
 *
 * @author Chuck Hagenbuch <chuck@horde.org>
 * @author Jan Schneider <jan@horde.org>
 * @author Mike Cochrane <mike@graftonhall.co.nz>
 */

require_once __DIR__ . '/lib/Application.php';
Horde_Registry::appInit('whups');

// Instantiate the blocks objects.
$blocks = $injector->getInstance('Horde_Core_Factory_BlockCollection')->create(['whups'], 'mybugs_layout');
$layout = $blocks->getLayoutManager();

// Handle requested actions.
$layout->handle(
    Util::getFormData('action'),
    (int) Util::getFormData('row'),
    (int) Util::getFormData('col')
);
if ($layout->updated()) {
    $prefs->setValue('mybugs_layout', $layout->serialize());
    if ($url = Horde::verifySignedUrl(Util::getFormData('url'))) {
        $url = new Horde_Url($url);
        $url->unique()->redirect();
    }
}

Whups::addTopbarSearch();

$page_output->header([
    'title' => sprintf(_("My %s :: Add Content"), $registry->get('name')),
]);
$notification->notify(['listeners' => 'status']);
$token = $session->getToken();
require $registry->get('templates', 'horde') . '/portal/edit.inc';
$page_output->footer();

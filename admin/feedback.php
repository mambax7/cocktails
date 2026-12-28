<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/
/**
 * Module: Cocktails
 *
 * @category        Module
 * @author          XOOPS Development Team <https://xoops.org>
 * @copyright       2000-2026 XOOPS Project (https://xoops.org)
 * @license         GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Module\Admin;
use Xmf\Request;
use Xoops\ModuleTools;

require_once __DIR__ . '/admin_header.php';

$adminObject = Admin::getInstance();
$feedback    = new ModuleTools\Common\ModuleFeedback();

$op                 = Request::getString('op', 'list', 'REQUEST');
$moduleDirName      = $GLOBALS['xoopsModule']->getVar('dirname');
$moduleDirNameUpper = \mb_strtoupper((string)$moduleDirName);
xoops_loadLanguage('feedback', $moduleDirName);

xoops_cp_header();

switch ($op) {
    case 'list':
    default:
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->displayNavigation('feedback.php'));
        $feedback->name  = $GLOBALS['xoopsUser']->getVar('name');
        $feedback->email = $GLOBALS['xoopsUser']->getVar('email');
        $feedback->site  = XOOPS_URL;
        /** @var \XoopsThemeForm $form */
        $form = $feedback->getFormFeedback();
        echo $form->render();
        break;
    case 'send':
        if (!$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('index.php', 3, implode(',', $GLOBALS['xoopsSecurity']->getErrors()));
        }
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->displayNavigation('feedback.php'));

        $your_name  = Request::getString('your_name', '', 'POST');
        $your_site  = Request::getString('your_site', '', 'POST');
        $your_mail  = Request::getString('your_mail', '', 'POST');
        $fb_type    = Request::getString('fb_type', '', 'POST');
        $fb_content = Request::getText('fb_content', '', 'POST');

        $title       = constant('_CO_COCKTAILS_FB_SEND_FOR') . $GLOBALS['xoopsModule']->getVar('dirname');
        $body        = constant('_CO_COCKTAILS_FB_NAME') . ': ' . $your_name . '<br>';
        $body        .= constant('_CO_COCKTAILS_FB_MAIL') . ': ' . $your_mail . '<br>';
        $body        .= constant('_CO_COCKTAILS_FB_SITE') . ': ' . $your_site . '<br>';
        $body        .= constant('_CO_COCKTAILS_FB_TYPE') . ': ' . $fb_type . '<br><br>';
        $body        .= constant('_CO_COCKTAILS_FB_TYPE_CONTENT') . ':<br>';
        $body        .= $fb_content;
        $xoopsMailer = xoops_getMailer();
        $xoopsMailer->useMail();
        $xoopsMailer->setToEmails($GLOBALS['xoopsModule']->getInfo('author_mail'));
        $xoopsMailer->setFromEmail($your_mail);
        $xoopsMailer->setFromName($your_name);
        $xoopsMailer->setSubject($title);
        $xoopsMailer->multimailer->isHTML(true);
        $xoopsMailer->setBody($body);
        $ret = $xoopsMailer->send();
        if ($ret) {
            redirect_header('index.php', 3, constant('_CO_COCKTAILS_FB_SEND_SUCCESS'));
        }

        $feedback->name    = $your_name;
        $feedback->email   = $your_mail;
        $feedback->site    = $your_site;
        $feedback->type    = $fb_type;
        $feedback->content = $fb_content;
        echo '<div align="center" style="width: 80%; padding: 10px; border: 2px solid #ff0000; color: #ff0000; margin-right:auto;margin-left:auto;">
            <h3>' . constant('_CO_COCKTAILS_FB_SEND_ERROR') . '</h3>
            </div>';
        $form = $feedback->getFormFeedback();
        echo $form->render();
        break;
}
require_once __DIR__ . '/admin_footer.php';

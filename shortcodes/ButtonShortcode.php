<?php
namespace Grav\Plugin\Shortcodes;

use Grav\Common\Utils;
use Thunder\Shortcode\Shortcode\ShortcodeInterface;

class ButtonShortcode extends Shortcode
{
    public function init()
    {
        $this->shortcode->getHandlers()->add('button', function(ShortcodeInterface $sc) {

            // Get shortcode content and parameters
            $str = $sc->getContent();

            $buttonurl= $sc->getParameter('url', $sc->getBbCode());
            $buttontarget= $sc->getParameter('target', $sc->getBbCode());
            $buttontype= $sc->getParameter('type', $sc->getBbCode());
            $buttonsize= $sc->getParameter('size', $sc->getBbCode());
            $buttonclasses= $sc->getParameter('classes', $sc->getBbCode());
            $buttonlabel= $sc->getParameter('label', $sc->getBbCode());

            if (empty($buttontype)) {
              $buttontype = "primary";
            }

            // A link to a page of this site (/course/modules/week-1) starts from the site's own folder, as Grav does
            // for Markdown links, so it works when Grav is installed in a folder such as /my-site
            if (!empty($buttonurl) && strpos($buttonurl, '/') === 0 && strpos($buttonurl, '//') !== 0) {
                $siteFolder = $this->grav['uri']->rootUrl(false);
                if ($siteFolder !== '' && $buttonurl !== $siteFolder && strpos($buttonurl, $siteFolder . '/') !== 0) {
                    $buttonurl = $siteFolder . $buttonurl;
                }
            }

            if (!empty($buttonurl) && !empty($buttonlabel)) {
                $output = '<p><a href="'.$buttonurl.'" target="'.$buttontarget.'" class="btn btn-'.$buttontype.' btn-'.$buttonsize.' '.$buttonclasses.'">'.$buttonlabel.'</a></p>';

                return $output;
            }

        });
    }
}

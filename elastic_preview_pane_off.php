<?php

/**
 * Preview Pane Toggle for the Elastic skin
 *
 * Adds a "Show preview pane" option to Settings > Preferences > Mailbox View.
 * When it is turned off, the Elastic skin shows the message list across the
 * whole window on desktop-sized screens, and messages open full-page on
 * double-click or Enter (the same "list" mode the old Larry skin offered).
 *
 * Phones and narrow windows are left alone: Elastic already shows one pane
 * at a time there.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see https://www.gnu.org/licenses/.
 */

class elastic_preview_pane_off extends rcube_plugin
{
    public $task = 'mail|settings';

    /** @var rcmail */
    private $rc;

    // Don't shorten this to 'preview_pane'. An old Roundcube option had that name,
    // and rcube_config::fix_legacy_props() still converts it to 'layout' and
    // drops it, so the user's choice would be lost.
    const PREF = 'elastic_preview_pane';

    function init()
    {
        $this->rc = rcmail::get_instance();
        $this->load_config();

        if ($this->rc->task == 'settings') {
            $this->add_hook('preferences_list', [$this, 'prefs_list']);
            $this->add_hook('preferences_save', [$this, 'prefs_save']);
            return;
        }

        // Mail task: only the main message list page, in a full HTML page,
        // only for Elastic (or a skin that extends Elastic), and only when
        // the user has turned the preview pane off.
        if ($this->rc->task == 'mail'
            && $this->rc->action == ''
            && $this->rc->output->type == 'html'
            && empty($_REQUEST['_framed'])
            && empty($_REQUEST['_extwin'])
            && $this->is_elastic()
            && !$this->preview_enabled()
        ) {
            // Add the class as early as possible so the pane never flashes on load.
            $this->rc->output->add_script(
                "document.documentElement.className += ' preview-pane-off';",
                'head_top'
            );
            $this->rc->output->set_env('elastic_preview_pane_off', true);
            $this->include_stylesheet('skins/elastic/elastic_preview_pane_off.css');
            $this->include_script('elastic_preview_pane_off.js');
        }
    }

    /**
     * True if the active skin is Elastic or one of its children.
     */
    private function is_elastic()
    {
        $skins = array_keys((array) $this->rc->output->skins);

        if (empty($skins)) {
            $skins = (array) $this->rc->config->get('skin');
        }

        return in_array('elastic', $skins);
    }

    private function preview_enabled()
    {
        $default = (bool) $this->rc->config->get('elastic_preview_pane_default', true);
        $value   = $this->rc->config->get(self::PREF, null);

        return $value === null ? $default : (bool) $value;
    }

    private function is_locked()
    {
        $dont_override = (array) $this->rc->config->get('dont_override', []);

        return in_array(self::PREF, $dont_override);
    }

    /**
     * preferences_list hook: add the checkbox to Mailbox View > Main Options
     */
    function prefs_list($args)
    {
        if ($args['section'] != 'mailbox' || $this->is_locked()) {
            return $args;
        }

        // The option only does something in Elastic, so hide it elsewhere.
        if (!$this->is_elastic()) {
            return $args;
        }

        $this->add_texts('localization/');

        $field_id = '_' . self::PREF;
        $checkbox = new html_checkbox(['name' => $field_id, 'id' => $field_id, 'value' => 1]);

        $args['blocks']['main']['options'][self::PREF] = [
            'title'   => html::label($field_id, rcube::Q($this->gettext('showpreviewpane'))),
            'content' => $checkbox->show($this->preview_enabled() ? 1 : 0),
        ];

        return $args;
    }

    /**
     * preferences_save hook
     */
    function prefs_save($args)
    {
        if ($args['section'] != 'mailbox' || $this->is_locked() || !$this->is_elastic()) {
            return $args;
        }

        $args['prefs'][self::PREF] = !empty(rcube_utils::get_input_value('_' . self::PREF, rcube_utils::INPUT_POST));

        return $args;
    }
}

<?php

namespace wolfsblvt\maximumsignaturelines\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
    private $config;
    private $user;
    private $template;
    private $on_signature_page = false;

    // The template is optional because a container cached before an update still passes two arguments.
    // Requiring it would make saving a signature fail fatally on such a board until its cache is purged.
    public function __construct(\phpbb\config\config $config, \phpbb\user $user, ?\phpbb\template\template $template = null)
    {
        $this->config = $config;
        $this->user = $user;
        $this->template = $template;
        $this->user->add_lang_ext('wolfsblvt/maximumsignaturelines', 'info_acp_maximumsignaturelines');
        $this->user->add_lang_ext('wolfsblvt/maximumsignaturelines', 'maximumsignaturelines');
    }

    public static function getSubscribedEvents()
    {
        return [
            'core.acp_board_config_edit_add' => 'add_board_setting',
            'core.message_parser_check_message' => 'check_signature_lines',
            'core.ucp_profile_modify_signature' => 'mark_signature_page',
            'core.page_header' => 'add_signature_page_hint',
        ];
    }

    public function add_board_setting($event)
    {
        if ($event['mode'] !== 'signature')
        {
            return;
        }

        $display_vars = $event['display_vars'];
        $vars = [];
        foreach ($display_vars['vars'] as $name => $definition)
        {
            $vars[$name] = $definition;
            if ($name === 'max_sig_chars')
            {
                $vars['wolfsblvt.maximumsignaturelines.limit'] = [
                    'lang' => 'MAXIMUMSIGNATURELINES_LIMIT',
                    'validate' => 'int:0:9999',
                    'type' => 'number:0:9999',
                    'explain' => true,
                ];
            }
        }

        $display_vars['vars'] = $vars;
        $event['display_vars'] = $display_vars;
    }

    public function mark_signature_page()
    {
        $this->on_signature_page = true;
    }

    public function add_signature_page_hint()
    {
        $limit = (int) $this->config['wolfsblvt.maximumsignaturelines.limit'];
        if (!$this->on_signature_page || $limit < 1)
        {
            return;
        }

        // phpBB assigns the explanation after the signature event, so it can only be extended here.
        $this->template->append_var('L_SIGNATURE_EXPLAIN', ' ' . $this->user->lang('MAXIMUMSIGNATURELINES_HINT', $limit));
    }

    public function check_signature_lines($event)
    {
        if ($event['mode'] !== 'sig')
        {
            return;
        }

        $limit = (int) $this->config['wolfsblvt.maximumsignaturelines.limit'];
        if ($limit < 1)
        {
            return;
        }

        $lines = preg_split('/\r\n|\r|\n/', $event['message']);
        $line_count = count($lines);
        if ($line_count <= $limit)
        {
            return;
        }

        $warn_msg = $event['warn_msg'];
        $warn_msg[] = $this->user->lang('MAXIMUMSIGNATURELINES_TOO_MANY', $line_count, $limit);
        $event['warn_msg'] = $warn_msg;
        $event['return'] = true;
    }
}

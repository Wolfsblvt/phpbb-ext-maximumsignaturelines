<?php

namespace wolfsblvt\maximumsignaturelines\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
    private $config;
    private $user;

    public function __construct(\phpbb\config\config $config, \phpbb\user $user)
    {
        $this->config = $config;
        $this->user = $user;
        $this->user->add_lang_ext('wolfsblvt/maximumsignaturelines', 'info_acp_maximumsignaturelines');
        $this->user->add_lang_ext('wolfsblvt/maximumsignaturelines', 'maximumsignaturelines');
    }

    public static function getSubscribedEvents()
    {
        return [
            'core.acp_board_config_edit_add' => 'add_board_setting',
            'core.message_parser_check_message' => 'check_signature_lines',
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

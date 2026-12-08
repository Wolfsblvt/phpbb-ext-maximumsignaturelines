<?php

namespace wolfsblvt\maximumsignaturelines\migrations;

class v1_0_0 extends \phpbb\db\migration\migration
{
    public function update_data()
    {
        return [
            ['config.add', ['wolfsblvt.maximumsignaturelines.limit', 4]],
        ];
    }
}

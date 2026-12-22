<?php

namespace DreamFactory\Core\Hadoop\Resources;

use DreamFactory\Core\SqlDb\Resources\Table;

/**
 * Class Table
 *
 * @package DreamFactory\Core\SqlDb\Resources
 */
class HiveTable extends Table
{
    /**
     * HiveQL LIKE takes a pattern without an ESCAPE clause, so role filter
     * lookup text in LIKE patterns is used as resolved.
     *
     * @return string
     */
    protected function getLikeWildcards()
    {
        return '';
    }
}

--TEST--
GH-26574: Property name conversion must not free the object (ISSET_ISEMPTY_PROP_OBJ, empty)
--FILE--
<?php
class PropName {
    public function __toString(): string {
        global $o;
        $o = null;
        return 'prop';
    }
}

$o = new stdClass;
$o->prop = 'value';
$name = new PropName;
var_dump(empty($o->{$name}));
?>
--EXPECT--
bool(false)

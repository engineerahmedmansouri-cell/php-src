--TEST--
GH-26574: Property name conversion must not free the object (FETCH_OBJ_IS)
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
var_dump($o->{$name} ?? 'default');
?>
--EXPECT--
string(5) "value"

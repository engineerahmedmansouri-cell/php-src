--TEST--
GH-26574: Property name conversion must not free the object (FETCH_OBJ_W)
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
$ref = &$o->{$name};
echo "done\n";
?>
--EXPECTF--
Fatal error: Uncaught Error: Attempt to modify property "prop" on null in %s:%d
Stack trace:
#0 {main}
  thrown in %s on line %d

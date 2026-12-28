--TEST--
GH-26574: Property name conversion must not free the object (ASSIGN_OBJ_OP)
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
$o->{$name} .= 'x';
echo "done\n";
?>
--EXPECT--
done

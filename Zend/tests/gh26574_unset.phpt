--TEST--
GH-26574: Property name conversion must not free the object (UNSET_OBJ)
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
unset($o->{$name});
echo "done\n";
?>
--EXPECT--
done

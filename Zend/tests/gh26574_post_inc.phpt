--TEST--
GH-26574: Property name conversion must not free the object (POST_INC_OBJ)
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
$o->prop = 5;
$name = new PropName;
$o->{$name}++;
echo "done\n";
?>
--EXPECT--
done

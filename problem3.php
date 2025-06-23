<?php
// ■ 仕様追加：
// House クラスを追加してください。
// echoする処理を1か所にまとめて、各クラスでは物件種別の「文字列」だけを持つようにしてください。
// 今後さらに物件種別が増えても柔軟に対応できるようにしてください。

// ■ 指示：
// 上記に従い実装にしてください。
// 設計意図を説明してください（コメントで1～5行ほどで）

// 補足 (実行方法)
// php problem3.php 

// 設計意図
//
//
//
//
//

class Property {
    public function display_type() {
        echo "Some property\n";
    }

}

class Apartment extends Property {
    public function display_type() {
        echo "Apartment\n";
    }
}

class House extends property {
    public function display_type(){
        echo $some_property.$Apartment;
    }
}

$apartment = new Apartment();
$apartment->display_type();

$property = new Property();
$property->display_type();

$property = new House();
$property->display_type();
<?php
// =====================
// ĐẾM KÝ TỰ CÓ DẤU TIẾNG VIỆT KIỂU TELEX
// =====================

function analyzeTelex($input) {
    $patterns = ["aw", "aa", "dd", "ee", "oo", "ow", "w"];
    $count = 0;
    $found = [];
    $i = 0;
    $length = strlen($input);

    while ($i < $length) {
        $matched = false;

        // Kiểm tra các mẫu 2 ký tự
        foreach (["aw", "aa", "dd", "ee", "oo", "ow"] as $pattern) {
            $len = strlen($pattern);
            if (substr($input, $i, $len) === $pattern) {
                $count++;
                $found[] = $pattern;
                $i += $len;
                $matched = true;
                break;
            }
        }

        // Nếu không khớp, kiểm tra ký tự 'w'
        if (!$matched) {
            if ($input[$i] === 'w') {
                $count++;
                $found[] = 'w';
            }
            $i++;
        }
    }

    return [$count, $found];
}

// =====================
// NHẬP DỮ LIỆU TỪ BÀN PHÍM
// =====================
echo "Nhập chuỗi ký tự latin (không dấu, không khoảng trắng): ";
$input = trim(fgets(STDIN));
$input = strtolower($input);

[$count, $found] = analyzeTelex($input);

// =====================
// IN KẾT QUẢ
// =====================
echo "----------------------------------------\n";
echo "Chuỗi nhập: $input\n";
echo "Số lượng ký tự có dấu tạo thành: $count\n";
if ($count > 0) {
    echo "Các ký tự phát hiện: " . implode(", ", $found) . "\n";
} else {
    echo "Không có ký tự nào có dấu được tạo thành.\n";
}
echo "----------------------------------------\n";
?>

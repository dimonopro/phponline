<?php
if (!empty($_POST['code'])) {
	// Получение PHP-кода из запроса
	$phpCode = $_POST['code'];
	
	ob_start(); // Захват результатов выполнения PHP-кода

	// Запуск PHP-кода
	eval($phpCode);

	$result = ob_get_clean(); // Получение результатов выполнения PHP-кода

	// Вывод результата
	echo $result;
	exit;	
}
if (isset($_POST['code']) && empty($_POST['code']) ) exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Executor</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	
	<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 20px;
        }
        #result, #php-code {
            margin-bottom: 10px;
        }
		#php-code {
			white-space:pre;color:black;font:16px Courier New,Courier,monospace;font-weight:bold;
		}
    </style>
</head>
<body>
    <div class="container">
        <form id="php-form">
            <div class="form-group">
                <label for="php-code">Enter PHP Code  <i>&lt;?php</i></label>
                <textarea id="php-code" rows="14" class="form-control"></textarea>
				<i>?&gt;</i>
            </div>
            <button type="button" id="execute-button" class="btn btn-primary">Execute PHP</button>
        </form>
        <div>
		<br />
            <h3>Result:</h3>
            <textarea id="result" rows="10" class="form-control" readonly></textarea>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            // Загрузка сохраненного PHP-кода из localstorage
            var storedCode = localStorage.getItem('phpCode');
            if (storedCode) {
                $("#php-code").val(storedCode);
            }

            // Обработчик события для выполнения PHP-кода по кнопке
            $("#execute-button").on("click", function () {
                var phpCode = $("#php-code").val();
                
                // Отправка кода на сервер
                $.ajax({
                    method: "POST",
                    url: "", // Файл на сервере, который будет выполнять PHP
                    data: { code: phpCode }, // Отправка PHP-кода
                    success: function (response) {
                        // Обработка ответа от сервера
                        $("#result").val(response);
                    },
                    error: function () {
                        $("#result").val("Error occurred during execution");
                    }
                });

                // Сохранение PHP-кода в localstorage
                localStorage.setItem('phpCode', phpCode);
            });
        });
    </script>
</body>
</html>

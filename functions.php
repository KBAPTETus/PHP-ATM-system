<?php

function showBalance(int $balance) : void{
	echo "Ваш баланс составляет: $balance руб.\n\n";
}
function deposit(int &$balance) :void{
	$input = trim(readline("Введите сумму для депозита на счет: "));
	if($input <= 0){
		echo "Сумма не может быть меньше нуля!\n\n";
		return;
	}
	$balance += $input;
	echo "Вы успешно положили на счет сумму: $input! Настоящий баланс равен: $balance\n\n";
}
function withdraw(int &$balance) : void{
	$input = trim(readline("Введите сумму для снятия со счета: "));
	if($input <= 0){
		echo "Сумма не может быть меньше нуля!\n\n";
		return;
	}
	if($input > $balance){
		echo "Недостаточно средств!\n\n";
		return;
	}
	$balance -= $input;
	echo "Вы успешно сняли со счёта сумму: $input! Настоящий баланс равен: $balance\n\n";
}
function showAbout() : void {
	echo "Программу написал KBAPTETu. 2026 год.\n\n";
}


?>
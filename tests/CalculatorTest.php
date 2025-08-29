<?php

use PHPUnit\Framework\TestCase;
use App\Calculator;


class CalculatorTest extends TestCase {
    private $calculator;

    protected function setUp(): void {
        $this->$calculator = new Calculator();
    }

    public function testSomar(){
        $a = 5;
        $b = 3;
        $esperado = 8;
        $resultado = $this->$calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testSomarNeg(){
        $a = -5;
        $b = -3;
        $esperado = -8;
        $resultado = $this->$calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testSomarZero(){
        $a = 5;
        $b = -0;
        $esperado = 5;
        $resultado = $this->$calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    
    ////

    ///

    public function testSubtrair(){
        $a = 10;
        $b = 4;
        $esperado = 6;
        $resultado = $this->$calculator->subtrair($a, $b);
        $this->assertEquals($esperado, $resultado);
    }
    
    public function testSubtrairNeg(){
        $a = 2;
        $b = 4;
        $esperado = -2;
        $resultado = $this->$calculator->subtrair($a, $b);
        $this->assertEquals($esperado, $resultado);
    }


    public function testMultiplicar(){
        $a = 7;
        $b = 6;
        $esperado = 42;
        $resultado = $this->$calculator->multiplicar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testMultiplicarZero(){
        $a = 0;
        $b = 6;
        $esperado = 0;
        $resultado = $this->$calculator->multiplicar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testMultiplicarNeg(){
        $a = -7;
        $b = -6;
        $esperado = 42;
        $resultado = $this->$calculator->multiplicar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testDividir(){
        $a = 20;
        $b = 4;
        $esperado = 5;
        $resultado = $this->$calculator->dividir($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testPotencia(){ // Potência com expoente positivo
        $a = 3;
        $b = 3;
        $esperado = 27;
        $resultado = $this->$calculator->potencia($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testPotenciaExpoenteZero(){ // Potência com expoente zero
        $a = 10;
        $b = 0;
        $esperado = 1;
        $resultado = $this->$calculator->potencia($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testPotenciaExpoenteNegativo(){ // Potência com expoente negativo
        $a = 2;
        $b = -2;
        $esperado = 0.25;
        $resultado = $this->$calculator->potencia($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testRaizQuadrada(){ // Raiz quadrada de número positivo
        $a = 49;
        $esperado = 7;
        $resultado = $this->$calculator->raizQuadrada($a);
        $this->assertEquals($esperado, $resultado);
    }

    public function testRaizQuadradaZero(){ // Raiz quadrada de zero
        $a = 0;
        $esperado = 0;
        $resultado = $this->$calculator->raizQuadrada($a);
        $this->assertEquals($esperado, $resultado);
    }

    public function testRaizQuadradaNegativo(){ // Raiz quadrada de número negativo
        $this->expectException(InvalidArgumentException::class);
        $this->$calculator->raizQuadrada(-9);
    }

    public function testFatorial(){ // Fatorial de número maior
        $a = 5;
        $esperado = 120;
        $resultado = $this->$calculator->fatorial($a);
        $this->assertEquals($esperado, $resultado);
    }

    public function testFatorialZero(){ // Fatorial de 0
        $a = 0;
        $esperado = 1;
        $resultado = $this->$calculator->fatorial($a);
        $this->assertEquals($esperado, $resultado);
    }

    public function testFatorialUm(){ // Fatorial de 1
        $a = 1;
        $esperado = 1;
        $resultado = $this->$calculator->fatorial($a);
        $this->assertEquals($esperado, $resultado);
    }

    public function testFatorialNegativo(){ // Fatorial de número negativo
        $this->expectException(InvalidArgumentException::class);
        $this->$calculator->fatorial(-3);
    }

    public function testEhParPositivoPar(){
        $this->assertTrue($this->$calculator->ehPar(4));
    }

    public function testEhParPositivoImpar(){
        $this->assertFalse($this->$calculator->ehPar(3));
    }

    public function testEhParZero(){
        $this->assertTrue($this->$calculator->ehPar(0));
    }

    public function testEhParNegativoPar(){
        $this->assertTrue($this->$calculator->ehPar(-6));
    }

    public function testEhParNegativoImpar(){
        $this->assertFalse($this->$calculator->ehPar(-7));
    }

    public function testMediaVariosNumeros(){
        $numeros = [1,2,3,4,5];
        $esperado = 3;
        $resultado = $this->$calculator->media($numeros);
        $this->assertEquals($esperado, $resultado);
    }

    public function testMediaUnicoNumero(){
        $numeros = [10];
        $esperado = 10;
        $resultado = $this->$calculator->media($numeros);
        $this->assertEquals($esperado, $resultado);
    }

    public function testMediaArrayVazio(){
        $this->expectException(InvalidArgumentException::class);
        $this->$calculator->media([]);
    }

    public function testMaiorNumeroPositivos(){
        $numeros = [1, 5, 9, 3];
        $esperado = 9;
        $resultado = $this->$calculator->maiorNumero($numeros);
        $this->assertEquals($esperado, $resultado);
    }

    public function testMaiorNumeroNegativos(){
        $numeros = [-10, -5, -2, -30];
        $esperado = -2;
        $resultado = $this->$calculator->maiorNumero($numeros);
        $this->assertEquals($esperado, $resultado);
    }

    public function testMaiorNumeroMisto(){
        $numeros = [-10, 0, 5, -3, 8];
        $esperado = 8;
        $resultado = $this->$calculator->maiorNumero($numeros);
        $this->assertEquals($esperado, $resultado);
    }

    public function testMaiorNumeroArrayVazio(){
        $this->expectException(InvalidArgumentException::class);
        $this->$calculator->maiorNumero([]);
    }
}

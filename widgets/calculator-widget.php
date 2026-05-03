<?php
if (!defined('ABSPATH')) exit;

class ECW_Calculator_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'calculator_widget';
    }

    public function get_title() {
        return 'Calculator';
    }

    public function get_icon() {
        return 'eicon-calculator';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function render() {
        ?>
        <div class="ecw-calculator">
            <input type="text" id="ecw-display" readonly>

            <div class="ecw-buttons">
                <button onclick="ecwClear()">C</button>
                <button onclick="ecwDelete()">⌫</button>
                <button onclick="ecwAppend('/')">÷</button>
                <button onclick="ecwAppend('*')">×</button>

                <button onclick="ecwAppend('7')">7</button>
                <button onclick="ecwAppend('8')">8</button>
                <button onclick="ecwAppend('9')">9</button>
                <button onclick="ecwAppend('-')">−</button>

                <button onclick="ecwAppend('4')">4</button>
                <button onclick="ecwAppend('5')">5</button>
                <button onclick="ecwAppend('6')">6</button>
                <button onclick="ecwAppend('+')">+</button>

                <button onclick="ecwAppend('1')">1</button>
                <button onclick="ecwAppend('2')">2</button>
                <button onclick="ecwAppend('3')">3</button>
                <button class="equal" onclick="ecwCalculate()">=</button>

                <button onclick="ecwAppend('0')" class="zero">0</button>
                <button onclick="ecwAppend('.')">.</button>
            </div>
        </div>

        <style>
        .ecw-calculator {
            max-width: 300px;
            margin: auto;
            background: #222;
            padding: 15px;
            border-radius: 10px;
        }

        #ecw-display {
            width: 100%;
            height: 50px;
            font-size: 20px;
            margin-bottom: 10px;
            text-align: right;
            padding: 10px;
            border: none;
            border-radius: 5px;
        }

        .ecw-buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }

        .ecw-buttons button {
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .ecw-buttons button:hover {
            opacity: 0.8;
        }

        .equal {
            background: #28a745;
            color: #fff;
            grid-row: span 2;
        }

        .zero {
            grid-column: span 2;
        }
        </style>

        <script>
        function ecwAppend(value) {
            document.getElementById('ecw-display').value += value;
        }

        function ecwClear() {
            document.getElementById('ecw-display').value = '';
        }

        function ecwDelete() {
            let val = document.getElementById('ecw-display').value;
            document.getElementById('ecw-display').value = val.slice(0, -1);
        }

        function ecwCalculate() {
            try {
                let result = eval(document.getElementById('ecw-display').value);
                document.getElementById('ecw-display').value = result;
            } catch {
                document.getElementById('ecw-display').value = 'Error';
            }
        }
        </script>
        <?php
    }
}
<?php
namespace CoreUI\Table;

use CoreUI\Table\Trait\Attributes;


/**
 *
 */
class Cell {

    use Attributes;

    private mixed  $value   = '';
    private ?bool  $is_show = null;


    /**
     * Создание ячейки.
     * @param mixed $value
     */
    public function __construct(mixed $value) {
        $this->value = $value;
    }


    /**
     * Преобразование значения ячейки в строку.
     * @return string
     */
    public function __toString(): string {

        if (is_scalar($this->value) || is_null($this->value)) {
            return (string)$this->value;
        }

        return (string)json_encode($this->value);
    }


    /**
     * Установка значения ячейки.
     * @param mixed $value
     * @return Cell
     */
    public function setValue(mixed $value): self {
        $this->value = $value;
        return $this;
    }


    /**
     * Получение значения ячейки.
     * @return mixed
     */
    public function getValue(): mixed {
        return $this->value;
    }


    /**
     * Установка видимости ячейки.
     * @param bool|null $is_show
     * @return self
     */
    public function setShow(?bool $is_show = null): self {
        $this->is_show = $is_show;
        return $this;
    }


    /**
     * Получение видимости ячейки.
     * @return bool|null
     */
    public function getShow():? bool {
        return $this->is_show;
    }


    /**
     * Преобразование в массив
     * @return array
     */
    public function toArray(): array {

        $data = [
            'value' => $this->value,
        ];

        if ( ! is_null($this->is_show)) {
            $data['show'] = $this->is_show;
        }

        $attr = $this->getAttributes();

        if ( ! is_null($attr)) {
            $data['attr'] = $attr;
        }

        return $data;
    }
}
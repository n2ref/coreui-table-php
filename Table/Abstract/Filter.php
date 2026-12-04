<?php
namespace CoreUI\Table\Abstract;


/**
 *
 */
abstract class Filter {

    protected ?string $id    = null;
    protected string  $field = '';

    /**
     * Установка идентификатора
     * @param string|null $id
     * @return $this
     */
    public function setId(?string $id = null): self {
        $this->id = $id;

        return $this;
    }


    /**
     * Получение идентификатора
     * @return string|null
     */
    public function getId():? string {
        return $this->id;
    }


    /**
     * Установка имени поля фильтра.
     * @param string $field
     * @return self
     */
    public function setField(string $field): self {

        $this->field = $field;
        return $this;
    }


    /**
     * Получение имени поля фильтра.
     * @return string
     */
    public function getField(): string {
        return $this->field;
    }


    /**
     * Установка поискового значения
     * @param mixed $value
     * @return self
     */
    abstract public function setValue(mixed $value): self;


    /**
     * Получение поискового значения
     * @return mixed
     */
    abstract public function getValue(): mixed;


    /**
     * Преобразование фильтра в массив.
     * @return array
     */
    public function toArray(): array {

        $data = [
            'field' => $this->field
        ];

        if ( ! is_null($this->id)) {
            $data['id'] = $this->id;
        }

        return $data;
    }
}
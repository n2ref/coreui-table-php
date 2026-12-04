<?php
namespace CoreUI\Table\Abstract;


/**
 *
 */
abstract class Search {

    protected ?string $id                = null;
    protected ?string $field             = null;
    protected mixed   $value             = null;
    protected ?\PDO   $connection        = null;
    protected ?string $label             = null;
    protected ?string $description       = null;
    protected ?string $description_label = null;
    protected ?string $suffix            = null;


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
     * Установка заголовка поиска.
     * @param string|null $label
     * @return $this
     */
    public function setLabel(?string $label = null): self {
        $this->label = $label;

        return $this;
    }


    /**
     * Получение заголовка поиска.
     * @return string|null
     */
    public function getLabel(): ?string {
        return $this->label;
    }


    /**
     * Установка имени поля поиска.
     * @param string|null $field
     * @return self
     */
    public function setField(?string $field): self {

        $this->field = $field;
        return $this;
    }


    /**
     * Получение имени поля поиска.
     * @return string|null
     */
    public function getField(): ?string {
        return $this->field;
    }


    /**
     * Получение описания поиска.
     * @return string|null
     */
    public function getDescription(): ?string {
        return $this->description;
    }


    /**
     * Установка описания поиска.
     * @param string|null $description
     * @return $this
     */
    public function setDescription(?string $description = null): self {

        $this->description = $description;
        return $this;
    }


    /**
     * Получение заголовка описания поиска.
     * @return string|null
     */
    public function getDescriptionLabel(): ?string {
        return $this->description_label;
    }


    /**
     * Установка заголовка описания поиска.
     * @param string|null $description
     * @return $this
     */
    public function setDescriptionLabel(?string $description = null): self {

        $this->description_label = $description;
        return $this;
    }


    /**
     * Получение суффикса поиска.
     * @return string|null
     */
    public function getSuffix(): ?string {
        return $this->suffix;
    }


    /**
     * Установка суффикса поиска.
     * @param string|null $suffix
     * @return $this
     */
    public function setSuffix(?string $suffix = null): self {

        $this->suffix = $suffix;
        return $this;
    }


    /**
     * Установка поискового значения
     * @param mixed $value
     * @return $this
     */
    public function setValue(mixed $value): self {

        $this->value = $value;
        return $this;
    }


    /**
     * Получение поискового значения
     * @return mixed
     */
    public function getValue(): mixed {

        return $this->value;
    }


    /**
     * Установка подключения к базе
     * @param \PDO|null $connection
     * @return $this
     */
    public function setConnection(?\PDO $connection): self {

        $this->connection = $connection;
        return $this;
    }


    /**
     * Получение подключения к базе
     * @return \PDO|null
     */
    public function getConnection(): ?\PDO {

        return $this->connection;
    }


    /**
     * Преобразование поиска в массив.
     * @return array
     */
    public function toArray(): array {

        $data = [
            'field' => $this->field
        ];

        if ( ! is_null($this->id)) {
            $data['id'] = $this->id;
        }
        if ( ! is_null($this->label)) {
            $data['label'] = $this->label;
        }
        if ( ! is_null($this->description)) {
            $data['description'] = $this->description;
        }
        if ( ! is_null($this->description_label)) {
            $data['descriptionLabel'] = $this->description_label;
        }
        if ( ! is_null($this->suffix)) {
            $data['suffix'] = $this->suffix;
        }

        return $data;
    }
}
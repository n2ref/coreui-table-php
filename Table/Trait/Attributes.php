<?php
namespace CoreUI\Table\Trait;


/**
 *
 */
trait Attributes {

    private ?array $attr = null;

    /**
     * Установка значения атрибута
     * @param string $name
     * @param string $value
     * @return self
     */
    public function setAttr(string $name, mixed $value = ''): self {

        if (is_null($this->attr)) {
            $this->attr = [];
        }

        $this->attr[$name] = $value;

        return $this;
    }


    /**
     * Установка значения в начале атрибута
     * @param string $name
     * @param string $value
     * @return self
     */
    public function setAttrPrepend(string $name, string $value): self {

        if (is_null($this->attr)) {
            $this->attr = [];
        }

        $this->attr[$name] = array_key_exists($name, $this->attr)
            ? $value . $this->attr[$name]
            : $value;

        return $this;
    }


    /**
     * Установка значения в конце атрибута
     * @param string $name
     * @param string $value
     * @return self
     */
    public function setAttrAppend(string $name, string $value): self {

        if (is_null($this->attr)) {
            $this->attr = [];
        }

        $this->attr[$name] = array_key_exists($name, $this->attr)
            ? $this->attr[$name] . $value
            : $value;

        return $this;
    }


    /**
     * Добавление класса
     * @param string $value
     * @return self
     */
    public function addAttrClass(string $value): self {

        if (is_null($this->attr)) {
            $this->attr = [];
        }

        $classes = preg_split('~\s+~', trim($this->attr['class'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        foreach (preg_split('~\s+~', trim($value), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $class) {
            if ( ! in_array($class, $classes, true)) {
                $classes[] = $class;
            }
        }

        if ( ! empty($classes)) {
            $this->attr['class'] = implode(' ', $classes);
        }

        return $this;
    }


    /**
     * Удаление класса
     * @param string $value
     * @return self
     */
    public function removeAttrClass(string $value): self {

        if ( ! is_null($this->attr) && array_key_exists('class', $this->attr)) {

            $remove  = preg_split('~\s+~', trim($value), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $classes = preg_split('~\s+~', trim($this->attr['class']), -1, PREG_SPLIT_NO_EMPTY) ?: [];

            $classes = array_values(array_filter($classes, static function($class) use($remove) {
                return ! in_array($class, $remove, true);
            }));

            $this->attr['class'] = implode(' ', $classes);
        }

        return $this;
    }


    /**
     * Установка атрибутов
     * @param array $attributes
     * @return self
     */
    public function setAttributes(array $attributes): self {

        if (is_null($this->attr)) {
            $this->attr = [];
        }

        foreach ($attributes as $attr => $value) {
            if (is_scalar($value) || is_null($value) || is_array($value)) {
                $this->attr[$attr] = $value;
            }
        }

        return $this;
    }


    /**
     * Получение всех атрибутов
     * @return array|null
     */
    public function getAttributes():? array {
        return $this->attr;
    }


    /**
     * Получение значения атрибута по имени.
     * @param string $name
     * @return mixed
     */
    public function getAttr(string $name): mixed {

        if ($this->attr && array_key_exists($name, $this->attr)) {
            return $this->attr[$name];
        } else {
            return null;
        }
    }
}
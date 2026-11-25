<?php

namespace webship;

use ship\template\AShipFunction;
use ship\template\TemplateObject;

/**
 * Class JSFunction.
 *
 * <p>An implementation of {@link AShipFunction} to provide dynamic JavaScript code.
 * This can be also represented as a {@link TemplateObject}.</p>
 */
class JSFunction extends AShipFunction {

    /**
     * The code (or {@link TemplateObject}).
     * @var TemplateObject|string
     */
    private TemplateObject|string $code;

    /**
     * Constructor.
     * @param TemplateObject|string $code The code.
     */
    public function __construct(TemplateObject|string $code) {
        $this->code = $code;
    }

    /**
     * @inheritDoc
     */
    public function generate() : string {
        return '(function(result) { ' . $this->code . ' })';
    }

    /**
     * Get the code (pure).
     * @return TemplateObject|string
     */
    public function getCode() : TemplateObject|string {
        return $this->code;
    }
}
?>
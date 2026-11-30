<?php
    namespace Figma;

    use Figma\Interfaces\iShape;

     abstract class Shape implements iShape {
        protected string $color;
        protected int $x;
        protected int $y;

        public function setPosition(int $x, int $y) {
            $this->x = $x;
            $this->y = $y;
        }

        public function getPosition(): array {
            return [$this->x, $this->y];
        }

        /**
         * Get the value of color
         */ 
        public function getColor()
        {
                return $this->color;
        }

        /**
         * Set the value of color
         *
         * @return  self
         */ 
        public function setColor(string $color)
        {
                // only allow a color name (red, blue, ...) or a hex code (#f00 or #ff0000)
                // this blocks CSS injection like "red; position: fixed; ..."
                if (!preg_match('/^(#[0-9a-fA-F]{3}|#[0-9a-fA-F]{6}|[a-zA-Z]+)$/', $color)) {
                        throw new \InvalidArgumentException("Invalid color: {$color}");
                }
                $this->color = $color;
                return $this;
        }
    }
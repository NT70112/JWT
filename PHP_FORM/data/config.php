<?php
class Config
{
    private array $settings;

    public function __construct(array $settings)
    {
        $this->settings = $settings;
    }

    public function get(string $key)
    {
        return $this->settings[$key];
    }
}
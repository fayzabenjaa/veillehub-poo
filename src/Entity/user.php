<?php

class User
{
    public function __construct(
        private string $nom,
        private string $prenom,
        private string $email,
        private ?int $id = null,
    ) {}

    public function getnom(): string { return $this->nom; }
    public function getprenom(): string { return $this->prenom; }
    public function getemail(): string { return $this->email; }
    public function getid(): ?int { return $this->id; }

}

?>
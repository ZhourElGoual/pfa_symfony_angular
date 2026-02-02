<?php
#[ORM\Entity]
class Client extends Utilisateur
{
    #[ORM\Column(length: 20)]
    private string $telephone;

    #[ORM\Column(length: 20)]
    private string $cin;

    #[ORM\Column(nullable: true)]
    private ?string $photoProfil = null;
}

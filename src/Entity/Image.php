<?php

namespace App\Entity;

use App\Repository\ImageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ImageRepository::class)]
class Image
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $url = null;

    #[ORM\ManyToOne(inversedBy: 'images')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Annnonces $annonce = null;

    /**
     * Récupère l'identifiant de l'image.
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Récupère l'URL de l'image.
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * Modifie l'URL de l'image.
     *
     * @param string $url
     * @return static
     */
    public function setUrl(string $url): static
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Récupère l'annonce associée à l'image.
     *
     * @return Annnonces|null
     */
    public function getAnnonce(): ?Annnonces
    {
        return $this->annonce;
    }

    /**
     * Associe une image à une annonce ou retire son association.
     *
     * @param Annnonces|null $annonce
     * @return static
     */
    public function setAnnonce(?Annnonces $annonce): static
    {
        $this->annonce = $annonce;

        return $this;
    }
}
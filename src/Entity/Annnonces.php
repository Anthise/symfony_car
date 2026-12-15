<?php

namespace App\Entity;

use App\Repository\AnnnoncesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnnnoncesRepository::class)]
class Annnonces
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $marque = null;

    #[ORM\Column(length: 255)]
    private ?string $modele = null;

    #[ORM\Column]
    private ?int $kilometrage = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 0)]
    private ?string $prix = null;

    #[ORM\Column]
    private ?int $nombreProprietaires = null;

    #[ORM\Column]
    private ?int $cylindree = null;

    #[ORM\Column]
    private ?int $puissance = null;

    #[ORM\Column(length: 255)]
    private ?string $carburant = null;

    #[ORM\Column]
    private ?int $anneMiseEnCirculation = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $transmission = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $options = null;

    /**
     * Collection des images associées à l'annonce.
     *
     * @var Collection<int, Image>
     */
    #[ORM\OneToMany(targetEntity: Image::class, mappedBy: 'annonce', orphanRemoval: true)]
    private Collection $images;

    /**
     * Initialise une collection vide pour les images.
     */
    public function __construct()
    {
        $this->images = new ArrayCollection();
    }

    /**
     * Récupère l'identifiant de l'annonce.
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Modifie l'identifiant de l'annonce.
     *
     * @param int $id
     * @return static
     */
    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Récupère la marque du véhicule.
     *
     * @return string|null
     */
    public function getMarque(): ?string
    {
        return $this->marque;
    }

    /**
     * Modifie la marque du véhicule.
     *
     * @param string $marque
     * @return static
     */
    public function setMarque(string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    /**
     * Récupère le modèle du véhicule.
     *
     * @return string|null
     */
    public function getModele(): ?string
    {
        return $this->modele;
    }

    /**
     * Modifie le modèle du véhicule.
     *
     * @param string $modele
     * @return static
     */
    public function setModele(string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    /**
     * Récupère le kilométrage du véhicule.
     *
     * @return int|null
     */
    public function getKilometrage(): ?int
    {
        return $this->kilometrage;
    }

    /**
     * Modifie le kilométrage du véhicule.
     *
     * @param int $kilometrage
     * @return static
     */
    public function setKilometrage(int $kilometrage): static
    {
        $this->kilometrage = $kilometrage;

        return $this;
    }

    /**
     * Récupère le prix du véhicule.
     *
     * @return string|null
     */
    public function getPrix(): ?string
    {
        return $this->prix;
    }

    /**
     * Modifie le prix du véhicule.
     *
     * @param string $prix
     * @return static
     */
    public function setPrix(string $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    /**
     * Récupère le nombre de propriétaires du véhicule.
     *
     * @return int|null
     */
    public function getNombreProprietaires(): ?int
    {
        return $this->nombreProprietaires;
    }

    /**
     * Modifie le nombre de propriétaires du véhicule.
     *
     * @param int $nombreProprietaires
     * @return static
     */
    public function setNombreProprietaires(int $nombreProprietaires): static
    {
        $this->nombreProprietaires = $nombreProprietaires;

        return $this;
    }

    /**
     * Récupère la cylindrée du véhicule.
     *
     * @return int|null
     */
    public function getCylindree(): ?int
    {
        return $this->cylindree;
    }

    /**
     * Modifie la cylindrée du véhicule.
     *
     * @param int $cylindree
     * @return static
     */
    public function setCylindree(int $cylindree): static
    {
        $this->cylindree = $cylindree;

        return $this;
    }

    /**
     * Récupère la puissance du véhicule.
     *
     * @return int|null
     */
    public function getPuissance(): ?int
    {
        return $this->puissance;
    }

    /**
     * Modifie la puissance du véhicule.
     *
     * @param int $puissance
     * @return static
     */
    public function setPuissance(int $puissance): static
    {
        $this->puissance = $puissance;

        return $this;
    }

    /**
     * Récupère le type de carburant du véhicule.
     *
     * @return string|null
     */
    public function getCarburant(): ?string
    {
        return $this->carburant;
    }

    /**
     * Modifie le type de carburant du véhicule.
     *
     * @param string $carburant
     * @return static
     */
    public function setCarburant(string $carburant): static
    {
        $this->carburant = $carburant;

        return $this;
    }

    /**
     * Récupère l'année de mise en circulation du véhicule.
     *
     * @return int|null
     */
    public function getAnneMiseEnCirculation(): ?int
    {
        return $this->anneMiseEnCirculation;
    }

    /**
     * Modifie l'année de mise en circulation du véhicule.
     *
     * @param int $anneMiseEnCirculation
     * @return static
     */
    public function setAnneMiseEnCirculation(int $anneMiseEnCirculation): static
    {
        $this->anneMiseEnCirculation = $anneMiseEnCirculation;

        return $this;
    }

    /**
     * Récupère la description du véhicule.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Modifie la description du véhicule.
     *
     * @param string $description
     * @return static
     */
    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Récupère l'URL de l'image de couverture.
     *
     * @return string|null
     */
    public function getImage(): ?string
    {
        return $this->image;
    }

    /**
     * Modifie l'URL de l'image de couverture.
     *
     * @param string|null $image
     * @return static
     */
    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Récupère le type de transmission du véhicule.
     *
     * @return string|null
     */
    public function getTransmission(): ?string
    {
        return $this->transmission;
    }

    /**
     * Modifie le type de transmission du véhicule.
     *
     * @param string|null $transmission
     * @return static
     */
    public function setTransmission(?string $transmission): static
    {
        $this->transmission = $transmission;

        return $this;
    }

    /**
     * Récupère les options du véhicule.
     *
     * @return string|null
     */
    public function getOptions(): ?string
    {
        return $this->options;
    }

    /**
     * Modifie les options du véhicule.
     *
     * @param string|null $options
     * @return static
     */
    public function setOptions(?string $options): static
    {
        $this->options = $options;

        return $this;
    }

    /**
     * Récupère toutes les images de la galerie.
     *
     * @return Collection<int, Image>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    /**
     * Ajoute une image à la galerie si elle n'est pas
     * déjà présente et l'associe à l'annonce.
     *
     * @param Image $image
     * @return static
     */
    public function addImage(Image $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setAnnonce($this);
        }

        return $this;
    }

    /**
     * Retire une image de la galerie et supprime
     * son association avec l'annonce.
     *
     * @param Image $image
     * @return static
     */
    public function removeImage(Image $image): static
    {
        if ($this->images->removeElement($image)) {
            if ($image->getAnnonce() === $this) {
                $image->setAnnonce(null);
            }
        }

        return $this;
    }
}
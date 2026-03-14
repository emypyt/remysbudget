<?php

namespace App\Entity;

use App\Repository\ListecoursesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ListecoursesRepository::class)]
class Listecourses
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'listes')]
    private Collection $users;

    #[ORM\OneToMany(mappedBy: 'liste', targetEntity: ArticleListe::class, orphanRemoval: true)]
    private Collection $articleListes;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->articleListes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->addListe($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            $user->removeListe($this);
        }

        return $this;
    }

    public function getArticleListes(): Collection
    {
        return $this->articleListes;
    }

    public function addArticleListe(ArticleListe $articleListe): static
    {
        if (!$this->articleListes->contains($articleListe)) {
            $this->articleListes->add($articleListe);
            $articleListe->setListe($this);
        }

        return $this;
    }

    public function removeArticleListe(ArticleListe $articleListe): static
    {
        if ($this->articleListes->removeElement($articleListe)) {
            if ($articleListe->getListe() === $this) {
                $articleListe->setListe(null);
            }
        }

        return $this;
    }
}

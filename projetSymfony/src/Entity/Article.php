<?php

namespace App\Entity;

use App\Repository\ArticleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArticleRepository::class)]
class Article
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    /**
     * @var Collection<int, Categorie>
     */
    #[ORM\ManyToMany(targetEntity: Categorie::class, inversedBy: 'articles')]
    private Collection $categories;

    /**
     * @var Collection<int, ArticleListe>
     */
    #[ORM\OneToMany(mappedBy: 'article', targetEntity: ArticleListe::class, orphanRemoval: true)]
    private Collection $articleListes;

    /**
     * @var Collection<int, ArticleMagasin>
     */
    #[ORM\OneToMany(
        mappedBy: 'article',
        targetEntity: ArticleMagasin::class,
        orphanRemoval: true,
        cascade: ['remove']
    )]
    private Collection $articleMagasins;

    public function __construct()
    {
        $this->categories = new ArrayCollection();
        $this->articleListes = new ArrayCollection();
        $this->articleMagasins = new ArrayCollection();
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

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    /**
     * @return Collection<int, Categorie>
     */
    public function getCategories(): Collection
    {
        return $this->categories;
    }

    public function addCategory(Categorie $category): static
    {
        if (!$this->categories->contains($category)) {
            $this->categories->add($category);
        }

        return $this;
    }

    public function removeCategory(Categorie $category): static
    {
        $this->categories->removeElement($category);

        return $this;
    }

    /**
     * @return Collection<int, ArticleListe>
     */
    public function getArticleListes(): Collection
    {
        return $this->articleListes;
    }

    public function addArticleListe(ArticleListe $articleListe): static
    {
        if (!$this->articleListes->contains($articleListe)) {
            $this->articleListes->add($articleListe);
            $articleListe->setArticle($this);
        }

        return $this;
    }

    public function removeArticleListe(ArticleListe $articleListe): static
    {
        if ($this->articleListes->removeElement($articleListe)) {
            if ($articleListe->getArticle() === $this) {
                $articleListe->setArticle(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ArticleMagasin>
     */
    public function getArticleMagasins(): Collection
    {
        return $this->articleMagasins;
    }

    public function addArticleMagasin(ArticleMagasin $articleMagasin): static
    {
        if (!$this->articleMagasins->contains($articleMagasin)) {
            $this->articleMagasins->add($articleMagasin);
            $articleMagasin->setArticle($this);
        }

        return $this;
    }

    public function removeArticleMagasin(ArticleMagasin $articleMagasin): static
    {
        if ($this->articleMagasins->removeElement($articleMagasin)) {
            if ($articleMagasin->getArticle() === $this) {
                $articleMagasin->setArticle(null);
            }
        }

        return $this;
    }
}

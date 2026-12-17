<?php

namespace App\Entity;

use App\Repository\FilmRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FilmRepository::class)]
#[ORM\Table(name: 'films')]
class Film
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private string $title = '';

    #[ORM\Column(length: 120)]
    private string $director = '';

    #[ORM\Column]
    private int $year = 2000;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(nullable: true)]
    private ?float $rating = null;

    #[ORM\Column(length: 500, nullable: true)]
    private ?string $posterUrl = null;

    #[ORM\Column]
    private bool $available = true;

    #[ORM\ManyToOne(targetEntity: Genre::class, inversedBy: 'films')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Genre $genre = null;

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): self { $this->title = $title; return $this; }
    public function getDirector(): string { return $this->director; }
    public function setDirector(string $director): self { $this->director = $director; return $this; }
    public function getYear(): int { return $this->year; }
    public function setYear(int $year): self { $this->year = $year; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }
    public function getRating(): ?float { return $this->rating; }
    public function setRating(?float $rating): self { $this->rating = $rating; return $this; }
    public function getPosterUrl(): ?string { return $this->posterUrl; }
    public function setPosterUrl(?string $posterUrl): self { $this->posterUrl = $posterUrl; return $this; }
    public function isAvailable(): bool { return $this->available; }
    public function setAvailable(bool $available): self { $this->available = $available; return $this; }
    public function getGenre(): ?Genre { return $this->genre; }
    public function setGenre(?Genre $genre): self { $this->genre = $genre; return $this; }
}

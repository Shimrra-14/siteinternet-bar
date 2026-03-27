<?php

namespace App\Entity;

use App\Repository\VideoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VideoRepository::class)]
class Video
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $videoUrl = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $videoFile = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $videoDescription = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $videoThumbnail = null;

#[ORM\Column(type: 'string', length: 255, nullable: true)]
private ?string $path = null;



    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVideoUrl(): ?string
    {
        return $this->videoUrl;
    }

    public function setVideoUrl(?string $videoUrl): static
    {
        $this->videoUrl = $videoUrl;

        return $this;
    }

    public function getVideoFile(): ?string
    {
        return $this->videoFile;
    }

    public function setVideoFile(?string $videoFile): static
    {
        $this->videoFile = $videoFile;

        return $this;
    }

    public function getVideoDescription(): ?string
    {
        return $this->videoDescription;
    }

    public function setVideoDescription(string $videoDescription): static
    {
        $this->videoDescription = $videoDescription;

        return $this;
    }

    public function getVideoThumbnail(): ?string
    {
        return $this->videoThumbnail;
    }

    public function setVideoThumbnail(?string $videoThumbnail): static
    {
        $this->videoThumbnail = $videoThumbnail;

        return $this;
    }

    public function getPath(): ?string
{
    return $this->path;
}

}

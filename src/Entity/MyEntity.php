<?php
namespace App\Entity;

use App\Repository\MyEntityRepository;
use DateTimeImmutable;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;

#[ORM\Entity(repositoryClass: MyEntityRepository::class)]
#[Context([DateTimeNormalizer::FORMAT_KEY => DateTimeInterface::RFC3339])]
class MyEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column]
    private \DateTimeImmutable $singleDate;

    /**
     * @var DateTimeImmutable[]
     */
    #[ORM\Column(type: Types::JSON, options: ['default' => '[]'])]
    private array $multiDates = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSingleDate(): DateTimeImmutable
    {
        return $this->singleDate;
    }

    public function setSingleDate(DateTimeImmutable $singleDate): MyEntity
    {
        $this->singleDate = $singleDate;

        return $this;
    }

    public function getMultiDates(): array
    {
        return $this->multiDates;
    }

    public function setMultiDates(array $multiDates): MyEntity
    {
        $this->multiDates = $multiDates;

        return $this;
    }
}
<?php

namespace App\Entity;

use App\Repository\CouponRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CouponRepository::class)]
class Coupon
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $code = null;

    #[ORM\Column(
        options: ['default' => true]
    )]
    private bool $status = true;

    #[ORM\ManyToOne(targetEntity: CouponType::class, inversedBy: 'coupon')]
    #[ORM\JoinColumn(nullable: false)]
    private CouponType $couponType;

    #[ORM\Column]
    private ?float $discount = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function isStatus(): ?bool
    {
        return $this->status;
    }

    public function setStatus(bool $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getCouponType(): CouponType
    {
        return $this->couponType;
    }

    public function setCouponType(CouponType $couponType): static
    {
        $this->couponType = $couponType;

        return $this;
    }

    public function getDiscount(): ?float
    {
        return $this->discount;
    }

    public function setDiscount(float $discount): static
    {
        $this->discount = $discount;

        return $this;
    }

    public function isFixed(): bool
    {
        return $this->couponType->getName() === CouponType::FIXED;
    }
}

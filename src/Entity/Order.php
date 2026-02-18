<?php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`order`')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $taxNumber = null;

    #[ORM\Column]
    private ?float $finalPrice = null;

    #[ORM\ManyToOne(targetEntity: Product::class, inversedBy: 'orders')]
    #[ORM\JoinColumn(nullable: false)]
    private Product $product;

    #[ORM\ManyToOne(targetEntity: Coupon::class, inversedBy: 'orders')]
    private Coupon $coupon;

    #[ORM\ManyToOne(targetEntity: CountryTaxRate::class, inversedBy: 'orders')]
    #[ORM\JoinColumn(nullable: false, referencedColumnName: 'code')]
    private CountryTaxRate $countryTaxRate;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTaxNumber(): ?string
    {
        return $this->taxNumber;
    }

    public function setTaxNumber(string $taxNumber): static
    {
        $this->taxNumber = $taxNumber;

        return $this;
    }

    public function getFinalPrice(): ?float
    {
        return $this->finalPrice;
    }

    public function setFinalPrice(float $finalPrice): static
    {
        $this->finalPrice = $finalPrice;

        return $this;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function setProduct(Product $product): static
    {
        $this->product = $product;

        return $this;
    }

    public function getCoupon(): Coupon
    {
        return $this->coupon;
    }

    public function setCoupon(Coupon $coupon): static
    {
        $this->coupon = $coupon;

        return $this;
    }

    public function getCountryTaxRate(): CountryTaxRate
    {
        return $this->countryTaxRate;
    }

    public function setCountryTaxRate(CountryTaxRate $countryTaxRate): static
    {
        $this->countryTaxRate = $countryTaxRate;

        return $this;
    }
}

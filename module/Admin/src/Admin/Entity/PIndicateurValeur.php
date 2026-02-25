<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PIndicateurValeur
 *
 * @ORM\Table(name="p_indicateur_valeur", indexes={@ORM\Index(name="fk_p_indicateur_valeur_p_tache1_idx", columns={"id_tache"}), @ORM\Index(name="fk_p_indicateur_valeur_p_indicateur1_idx", columns={"id_indicateur"})})
 * @ORM\Entity
 */
class PIndicateurValeur
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="valeur", type="string", length=245, nullable=true)
     */
    private $valeur;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_prevue", type="datetime", nullable=true)
     */
    private $datePrevue;

    /**
     * @var \Admin\Entity\PIndicateur
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PIndicateur")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_indicateur", referencedColumnName="id")
     * })
     */
    private $idIndicateur;

    /**
     * @var \Admin\Entity\PTache
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PTache")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tache", referencedColumnName="id")
     * })
     */
    private $idTache;



    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set valeur
     *
     * @param string $valeur
     *
     * @return PIndicateurValeur
     */
    public function setValeur($valeur)
    {
        $this->valeur = $valeur;

        return $this;
    }

    /**
     * Get valeur
     *
     * @return string
     */
    public function getValeur()
    {
        return $this->valeur;
    }

    /**
     * Set datePrevue
     *
     * @param \DateTime $datePrevue
     *
     * @return PIndicateurValeur
     */
    public function setDatePrevue($datePrevue)
    {
        $this->datePrevue = $datePrevue;

        return $this;
    }

    /**
     * Get datePrevue
     *
     * @return \DateTime
     */
    public function getDatePrevue()
    {
        return $this->datePrevue;
    }

    /**
     * Set idIndicateur
     *
     * @param \Admin\Entity\PIndicateur $idIndicateur
     *
     * @return PIndicateurValeur
     */
    public function setIdIndicateur(\Admin\Entity\PIndicateur $idIndicateur = null)
    {
        $this->idIndicateur = $idIndicateur;

        return $this;
    }

    /**
     * Get idIndicateur
     *
     * @return \Admin\Entity\PIndicateur
     */
    public function getIdIndicateur()
    {
        return $this->idIndicateur;
    }

    /**
     * Set idTache
     *
     * @param \Admin\Entity\PTache $idTache
     *
     * @return PIndicateurValeur
     */
    public function setIdTache(\Admin\Entity\PTache $idTache = null)
    {
        $this->idTache = $idTache;

        return $this;
    }

    /**
     * Get idTache
     *
     * @return \Admin\Entity\PTache
     */
    public function getIdTache()
    {
        return $this->idTache;
    }
}

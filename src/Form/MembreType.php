<?php

namespace App\Form;

use App\Entity\Abonnement;
use App\Entity\Membre;
use App\Entity\Coach;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MembreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Entrez le nom'],
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Entrez le prénom'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr' => ['class' => 'form-control', 'placeholder' => 'exemple@email.com'],
            ])
            ->add('telephone', TelType::class, [
                'label' => 'Téléphone',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => '+216 XX XXX XXX'],
            ])
            ->add('coach', EntityType::class, [
                'class' => Coach::class,
                'choice_label' => function (Coach $coach) {
                    return $coach->getNom() . ' — ' . $coach->getSpecialite();
                },
                'label' => 'Coach assigné',
                'required' => false,
                'placeholder' => '-- Aucun coach --',
                'attr' => ['class' => 'form-select'],
            ])
            ->add('abonnement', EntityType::class, [
                'class' => Abonnement::class,
                'choice_label' => function (Abonnement $abo) {
                    $statut = $abo->isActif() ? '✅ Actif' : '❌ Expiré';
                    return sprintf(
                        '#%d — %s — %.2f DT — %s au %s [%s]',
                        $abo->getId(),
                        $abo->getTypeLabel(),
                        $abo->getPrix(),
                        $abo->getDateDebut()->format('d/m/Y'),
                        $abo->getDateFin()->format('d/m/Y'),
                        $statut
                    );
                },
                'query_builder' => function (\App\Repository\AbonnementRepository $repo) use ($options) {
                    $qb = $repo->createQueryBuilder('a')
                        ->leftJoin('a.membre', 'm')
                        ->where('m.id IS NULL')
                        ->orderBy('a.dateFin', 'DESC');

                    // En mode édition, inclure l'abonnement déjà assigné au membre
                    /** @var Membre|null $membre */
                    $membre = $options['data'] ?? null;
                    if ($membre && $membre->getAbonnement()) {
                        $qb->orWhere('a.id = :aboId')
                           ->setParameter('aboId', $membre->getAbonnement()->getId());
                    }

                    return $qb;
                },
                'label' => 'Abonnement',
                'required' => false,
                'placeholder' => '-- Aucun abonnement --',
                'attr' => ['class' => 'form-select'],
                'help' => 'Seuls les abonnements non encore assignés sont affichés.',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Membre::class,
        ]);
    }
}

import { useRef } from "react";
import { motion, useInView } from "framer-motion";
import { Card, CardContent } from "@/components/ui/card";
import { SectionHeader } from "@/components/shared/SectionHeader";
import { Heart, Users, Globe, Leaf, HandHeart, Store } from "lucide-react";

const fadeUp = {
  hidden: { opacity: 0, y: 24 },
  visible: (i = 0) => ({
    opacity: 1,
    y: 0,
    transition: { delay: i * 0.1, duration: 0.5 },
  }),
};

const AnimatedSection = ({ children, className }) => {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true, margin: "-60px" });
  return (
    <motion.div
      ref={ref}
      initial="hidden"
      animate={isInView ? "visible" : "hidden"}
      variants={fadeUp}
      className={className}
    >
      {children}
    </motion.div>
  );
};

export default function AboutPage() {
  const values = [
    {
      icon: Heart,
      title: "Passion",
      desc: "Nous sélectionnons chaque produit avec soin et passion pour vous offrir le meilleur.",
      color: "text-primary",
      bg: "bg-primary/8",
    },
    {
      icon: Users,
      title: "Proximité",
      desc: "Nous croyons en une relation de confiance et de proximité avec nos clients.",
      color: "text-secondary",
      bg: "bg-secondary/8",
    },
    {
      icon: Globe,
      title: "Diversité",
      desc: "Nous célébrons la richesse des cultures africaine, antillaise et maghrébine.",
      color: "text-warning",
      bg: "bg-warning/8",
    },
    {
      icon: Leaf,
      title: "Qualité",
      desc: "Des produits authentiques et de qualité, importés ou produits localement.",
      color: "text-chart-4",
      bg: "bg-chart-4/8",
    },
    {
      icon: HandHeart,
      title: "Solidarité",
      desc: "Nous soutenons les producteurs locaux et les communautés d'ici et d'ailleurs.",
      color: "text-secondary",
      bg: "bg-secondary/8",
    },
    {
      icon: Store,
      title: "Dynamisme",
      desc: "Apporter un souffle nouveau au quartier Quantinière, c'est notre mission.",
      color: "text-primary",
      bg: "bg-primary/8",
    },
  ];

  return (
    <div className="py-12 md:py-20">
      {/* Header */}
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        <SectionHeader
          title="Notre Histoire"
          subtitle="Découvrez l'histoire d'Estelle, Tino et de leur épicerie exotique au cœur de Trélazé."
        />
      </div>

      {/* Story section */}
      <section className="max-w-7xl mx-auto px-4 sm:px-6 mb-16 md:mb-24">
        <AnimatedSection>
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-14 items-center">
            {/* Image */}
            <div className="relative">
              <div className="rounded-2xl overflow-hidden shadow-lg aspect-[4/3]">
                <img
                  src="https://images.unsplash.com/photo-1550989460-0adf9ea622e2?w=700&h=500&fit=crop"
                  alt="Le Marché de Tino - boutique"
                  className="w-full h-full object-cover"
                />
              </div>
              {/* Decorative accent */}
              <div className="absolute -bottom-4 -right-4 w-24 h-24 rounded-2xl bg-primary/10 -z-10" />
              <div className="absolute -top-4 -left-4 w-16 h-16 rounded-xl bg-secondary/10 -z-10" />
            </div>

            {/* Text */}
            <div>
              <h3 className="font-heading text-xl sm:text-2xl font-semibold text-foreground leading-snug">
                Estelle & Tino : une aventure familiale
              </h3>
              <div className="mt-5 space-y-4 text-sm sm:text-base font-body text-muted-foreground leading-relaxed">
                <p>
                  Le Marché de Tino est né de la passion d'<strong className="text-foreground">Estelle Gnaly</strong> et de son mari <strong className="text-foreground">Tino</strong> pour les saveurs du monde. Installés dans le quartier Quantinière à Trélazé, au <strong className="text-foreground">13, rue Christophe-Colomb</strong>, ils ont ouvert leur épicerie exotique avec l'ambition d'apporter un nouvel élan au quartier.
                </p>
                <p>
                  Après la fermeture de la précédente boutique, Estelle et Tino ont relevé le défi de redonner vie à ce commerce de proximité. Leur mission : proposer une variété de produits africains, antillais et maghrébins de qualité, tout en valorisant les producteurs locaux de la région d'Anjou.
                </p>
                <p>
                  Plus qu'un simple commerce, Le Marché de Tino est un lieu de rencontre et de partage, où chaque client est accueilli comme un membre de la famille. Venez découvrir les saveurs du monde, tout près de chez vous.
                </p>
              </div>
            </div>
          </div>
        </AnimatedSection>
      </section>

      {/* Values section */}
      <section className="py-16 md:py-24 bg-muted/50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <AnimatedSection>
            <SectionHeader
              title="Nos Valeurs"
              subtitle="Ce qui nous anime au quotidien dans notre épicerie."
            />
          </AnimatedSection>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            {values.map((value, i) => (
              <AnimatedSection key={value.title}>
                <motion.div custom={i} variants={fadeUp}>
                  <Card className="border-border/40 shadow-card hover:shadow-card-hover transition-shadow duration-300 h-full">
                    <CardContent className="p-6">
                      <div className={`w-12 h-12 rounded-xl ${value.bg} flex items-center justify-center mb-4`}>
                        <value.icon className={`w-6 h-6 ${value.color}`} />
                      </div>
                      <h3 className="font-heading text-lg font-semibold text-foreground">
                        {value.title}
                      </h3>
                      <p className="mt-2 text-sm font-body text-muted-foreground leading-relaxed">
                        {value.desc}
                      </p>
                    </CardContent>
                  </Card>
                </motion.div>
              </AnimatedSection>
            ))}
          </div>
        </div>
      </section>

      {/* Second image section */}
      <section className="max-w-7xl mx-auto px-4 sm:px-6 py-16 md:py-24">
        <AnimatedSection>
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-14 items-center">
            <div className="order-2 lg:order-1">
              <h3 className="font-heading text-xl sm:text-2xl font-semibold text-foreground leading-snug">
                Un lieu vivant au cœur du quartier
              </h3>
              <div className="mt-5 space-y-4 text-sm sm:text-base font-body text-muted-foreground leading-relaxed">
                <p>
                  Le Marché de Tino, c'est bien plus qu'une épicerie. C'est un point de rencontre pour les habitants du quartier Quantinière, un endroit où l'on échange des recettes, des conseils et des sourires.
                </p>
                <p>
                  Estelle et Tino mettent un point d'honneur à connaître leurs clients, à les conseiller sur les meilleurs produits et à leur faire découvrir de nouvelles saveurs. Chaque visite au Marché de Tino est une invitation au voyage.
                </p>
              </div>
            </div>
            <div className="order-1 lg:order-2 relative">
              <div className="rounded-2xl overflow-hidden shadow-lg aspect-[4/3]">
                <img
                  src="https://images.unsplash.com/photo-1734076459124-308d638c5d92?w=700&h=500&fit=crop"
                  alt="Ambiance du Marché de Tino"
                  className="w-full h-full object-cover"
                />
              </div>
              <div className="absolute -bottom-4 -left-4 w-20 h-20 rounded-2xl bg-secondary/10 -z-10" />
            </div>
          </div>
        </AnimatedSection>
      </section>
    </div>
  );
}

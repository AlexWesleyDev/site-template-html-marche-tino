import { useState, useEffect, useRef } from "react";
import { Link } from "react-router-dom";
import { motion, useInView } from "framer-motion";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { SectionHeader } from "@/components/shared/SectionHeader";
import { ProductCard } from "@/components/shared/ProductCard";
import { STORE_INFO, PRODUCTS, NEWS } from "@/data/mockData";
import {
  ArrowRight,
  MapPin,
  Clock,
  Phone,
  Instagram,
  Facebook,
  Globe,
  Leaf,
  Heart,
  ShoppingBag,
  Star,
  ChevronRight,
} from "lucide-react";

const fadeUp = {
  hidden: { opacity: 0, y: 24 },
  visible: (i = 0) => ({
    opacity: 1,
    y: 0,
    transition: { delay: i * 0.1, duration: 0.5, ease: [0.25, 0.46, 0.45, 0.94] },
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

export default function HomePage() {
  const featuredProducts = PRODUCTS.slice(0, 6);
  const latestNews = NEWS.slice(0, 3);

  return (
    <div>
      {/* ===== HERO SECTION ===== */}
      <section className="relative min-h-[85vh] md:min-h-[90vh] flex items-center overflow-hidden">
        {/* Background image */}
        <div className="absolute inset-0">
          <img
            src="https://images.unsplash.com/photo-1734076459124-308d638c5d92?w=1600&h=900&fit=crop"
            alt="Le Marché de Tino"
            className="w-full h-full object-cover"
          />
          <div className="absolute inset-0 bg-gradient-hero" />
          <div className="absolute inset-0 bg-accent/50" />
        </div>

        <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 py-20 md:py-28 w-full">
          <div className="max-w-2xl">
            <motion.div
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.6, ease: [0.25, 0.46, 0.45, 0.94] }}
            >
              <Badge className="mb-6 bg-primary/20 text-primary-foreground border-primary-foreground/20 font-body text-xs px-3 py-1">
                <MapPin className="w-3 h-3 mr-1.5" />
                {STORE_INFO.quartier}, {STORE_INFO.city}
              </Badge>
            </motion.div>

            <motion.h1
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.6, delay: 0.1, ease: [0.25, 0.46, 0.45, 0.94] }}
              className="font-heading text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight text-accent-foreground"
            >
              Bienvenue au{" "}
              <span className="text-primary">Marché de Tino</span>
            </motion.h1>

            <motion.p
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.6, delay: 0.2 }}
              className="mt-5 text-base md:text-lg font-body text-accent-foreground/80 leading-relaxed max-w-xl"
            >
              Votre épicerie exotique à Trélazé. Découvrez une grande variété de produits
              africains, antillais et maghrébins, ainsi que des produits locaux d'Anjou.
            </motion.p>

            <motion.div
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.6, delay: 0.3 }}
              className="mt-8 flex flex-wrap gap-3"
            >
              <Link to="/produits">
                <Button variant="premium" size="lg">
                  Découvrir nos produits
                  <ArrowRight className="w-4 h-4" />
                </Button>
              </Link>
              <Link to="/contact">
                <Button variant="hero" size="lg">
                  <Phone className="w-4 h-4" />
                  Nous contacter
                </Button>
              </Link>
            </motion.div>

            {/* Quick info */}
            <motion.div
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              transition={{ duration: 0.6, delay: 0.5 }}
              className="mt-10 flex flex-wrap gap-4 text-accent-foreground/70"
            >
              <div className="flex items-center gap-2 text-sm font-body">
                <Clock className="w-4 h-4 text-primary" />
                Lun-Sam : 9h-19h
              </div>
              <div className="flex items-center gap-2 text-sm font-body">
                <MapPin className="w-4 h-4 text-primary" />
                {STORE_INFO.address}
              </div>
            </motion.div>
          </div>
        </div>
      </section>

      {/* ===== PRESENTATION SECTION ===== */}
      <section className="py-16 md:py-24 bg-background">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <AnimatedSection>
            <div className="text-center max-w-3xl mx-auto mb-14">
              <h2 className="font-heading text-2xl sm:text-3xl lg:text-4xl font-semibold text-foreground leading-tight">
                Un monde de saveurs à votre porte
              </h2>
              <p className="mt-4 text-base md:text-lg font-body text-muted-foreground leading-relaxed">
                Le Marché de Tino vous propose le meilleur de l'Afrique, des Antilles et du Maghreb,
                avec une touche locale pour satisfaire toutes les envies.
              </p>
              <div className="mt-4 w-16 h-1 rounded-full bg-primary mx-auto" />
            </div>
          </AnimatedSection>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            {[
              {
                icon: Globe,
                title: "Produits Africains",
                desc: "Manioc, banane plantain, épices, sauces et bien plus encore.",
                color: "text-primary",
                bgColor: "bg-primary/8",
              },
              {
                icon: Leaf,
                title: "Produits Antillais",
                desc: "Fruits tropicaux, piments, épices créoles et spécialités.",
                color: "text-secondary",
                bgColor: "bg-secondary/8",
              },
              {
                icon: Star,
                title: "Produits Maghrébins",
                desc: "Couscous, dattes, olives, épices et pâtisseries orientales.",
                color: "text-warning",
                bgColor: "bg-warning/8",
              },
              {
                icon: Heart,
                title: "Produits Locaux",
                desc: "Miel d'Anjou, savons artisanaux, biscuits régionaux.",
                color: "text-chart-4",
                bgColor: "bg-chart-4/8",
              },
            ].map((item, i) => (
              <AnimatedSection key={item.title}>
                <motion.div custom={i} variants={fadeUp}>
                  <Card className="border-border/40 shadow-card hover:shadow-card-hover transition-shadow duration-300 h-full">
                    <CardContent className="p-6">
                      <div className={`w-12 h-12 rounded-xl ${item.bgColor} flex items-center justify-center mb-4`}>
                        <item.icon className={`w-6 h-6 ${item.color}`} />
                      </div>
                      <h3 className="font-heading text-lg font-semibold text-foreground">
                        {item.title}
                      </h3>
                      <p className="mt-2 text-sm font-body text-muted-foreground leading-relaxed">
                        {item.desc}
                      </p>
                    </CardContent>
                  </Card>
                </motion.div>
              </AnimatedSection>
            ))}
          </div>
        </div>
      </section>

      {/* ===== FEATURED PRODUCTS ===== */}
      <section className="py-16 md:py-24 bg-muted/50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <AnimatedSection>
            <div className="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-10 md:mb-14 gap-4">
              <div>
                <h2 className="font-heading text-2xl sm:text-3xl lg:text-4xl font-semibold text-foreground leading-tight">
                  Nos produits phares
                </h2>
                <p className="mt-3 text-base md:text-lg font-body text-muted-foreground">
                  Découvrez notre sélection de produits populaires
                </p>
                <div className="mt-4 w-16 h-1 rounded-full bg-primary" />
              </div>
              <Link to="/produits">
                <Button variant="outline" className="gap-2">
                  Voir tous les produits
                  <ArrowRight className="w-4 h-4" />
                </Button>
              </Link>
            </div>
          </AnimatedSection>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            {featuredProducts.map((product, i) => (
              <AnimatedSection key={product.id}>
                <motion.div custom={i} variants={fadeUp}>
                  <ProductCard product={product} showRecipeLink />
                </motion.div>
              </AnimatedSection>
            ))}
          </div>
        </div>
      </section>

      {/* ===== NEWS / ACTUALITÉS ===== */}
      <section className="py-16 md:py-24 bg-background">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <AnimatedSection>
            <div className="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-10 md:mb-14 gap-4">
              <div>
                <h2 className="font-heading text-2xl sm:text-3xl lg:text-4xl font-semibold text-foreground leading-tight">
                  Actualités & Promotions
                </h2>
                <p className="mt-3 text-base md:text-lg font-body text-muted-foreground">
                  Restez informé de nos dernières nouveautés
                </p>
                <div className="mt-4 w-16 h-1 rounded-full bg-primary" />
              </div>
              <Link to="/actualites">
                <Button variant="outline" className="gap-2">
                  Toutes les actualités
                  <ArrowRight className="w-4 h-4" />
                </Button>
              </Link>
            </div>
          </AnimatedSection>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
            {latestNews.map((article, i) => (
              <AnimatedSection key={article.id}>
                <motion.div custom={i} variants={fadeUp}>
                  <Card className="group overflow-hidden border-border/50 shadow-card hover:shadow-card-hover transition-shadow duration-300 flex flex-col h-full">
                    <div className="relative overflow-hidden aspect-[16/10]">
                      <img
                        src={article.image}
                        alt={article.title}
                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        loading="lazy"
                      />
                      <div className="absolute top-3 left-3">
                        <Badge className="bg-primary text-primary-foreground font-body text-[11px] border-transparent">
                          {article.tag}
                        </Badge>
                      </div>
                    </div>
                    <CardContent className="p-5 flex flex-col flex-1">
                      <time className="text-xs font-body text-muted-foreground">
                        {new Date(article.date).toLocaleDateString("fr-FR", {
                          day: "numeric",
                          month: "long",
                          year: "numeric",
                        })}
                      </time>
                      <h3 className="mt-2 font-heading text-base font-semibold text-foreground leading-snug">
                        {article.title}
                      </h3>
                      <p className="mt-2 text-sm font-body text-muted-foreground leading-relaxed line-clamp-2">
                        {article.excerpt}
                      </p>
                      <div className="mt-auto pt-3">
                        <Link to="/actualites" className="inline-flex items-center gap-1 text-sm font-body font-medium text-primary hover:text-primary/80 transition-colors">
                          Lire la suite
                          <ChevronRight className="w-3.5 h-3.5" />
                        </Link>
                      </div>
                    </CardContent>
                  </Card>
                </motion.div>
              </AnimatedSection>
            ))}
          </div>
        </div>
      </section>

      {/* ===== SOCIAL / CTA ===== */}
      <section className="py-16 md:py-24 bg-muted/50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <AnimatedSection>
            <div className="rounded-2xl bg-accent text-accent-foreground overflow-hidden relative">
              <div className="absolute inset-0 opacity-5">
                <img
                  src="https://images.unsplash.com/photo-1699210260087-347545f89de6?w=1200&h=600&fit=crop"
                  alt=""
                  className="w-full h-full object-cover"
                />
              </div>
              <div className="relative p-8 md:p-14 lg:p-16">
                <div className="max-w-2xl">
                  <h2 className="font-heading text-2xl sm:text-3xl lg:text-4xl font-semibold leading-tight text-accent-foreground">
                    Suivez-nous sur les réseaux sociaux
                  </h2>
                  <p className="mt-4 text-base font-body text-accent-foreground/70 leading-relaxed">
                    Restez connecté avec Le Marché de Tino. Retrouvez nos arrivages, promotions
                    et recettes sur nos réseaux sociaux.
                  </p>
                  <div className="mt-8 flex flex-wrap gap-3">
                    <a href={STORE_INFO.social.instagram} target="_blank" rel="noopener noreferrer">
                      <Button variant="hero" size="lg" className="gap-2">
                        <Instagram className="w-5 h-5" />
                        Instagram
                      </Button>
                    </a>
                    <a href={STORE_INFO.social.facebook} target="_blank" rel="noopener noreferrer">
                      <Button variant="hero" size="lg" className="gap-2">
                        <Facebook className="w-5 h-5" />
                        Facebook
                      </Button>
                    </a>
                    <a href={STORE_INFO.social.whatsapp} target="_blank" rel="noopener noreferrer">
                      <Button variant="hero" size="lg" className="gap-2">
                        <Phone className="w-5 h-5" />
                        WhatsApp
                      </Button>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </AnimatedSection>
        </div>
      </section>

      {/* ===== MAP / VISIT US ===== */}
      <section className="py-16 md:py-24 bg-background">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <AnimatedSection>
            <SectionHeader
              title="Venez nous rendre visite"
              subtitle="Nous sommes situés au cœur du quartier Quantinière à Trélazé."
            />
          </AnimatedSection>

          <AnimatedSection>
            <div className="grid grid-cols-1 lg:grid-cols-5 gap-6">
              {/* Info */}
              <div className="lg:col-span-2 space-y-5">
                <Card className="border-border/50 shadow-card">
                  <CardContent className="p-6 space-y-5">
                    <div className="flex items-start gap-3">
                      <div className="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                        <MapPin className="w-5 h-5 text-primary" />
                      </div>
                      <div>
                        <h4 className="font-heading text-sm font-semibold text-foreground">Adresse</h4>
                        <p className="text-sm font-body text-muted-foreground mt-0.5">
                          {STORE_INFO.address}<br />
                          {STORE_INFO.postalCode} {STORE_INFO.city}
                        </p>
                      </div>
                    </div>
                    <div className="flex items-start gap-3">
                      <div className="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                        <Phone className="w-5 h-5 text-primary" />
                      </div>
                      <div>
                        <h4 className="font-heading text-sm font-semibold text-foreground">Téléphone</h4>
                        <p className="text-sm font-body text-muted-foreground mt-0.5">{STORE_INFO.phone}</p>
                      </div>
                    </div>
                    <div className="flex items-start gap-3">
                      <div className="w-10 h-10 rounded-lg bg-secondary/10 flex items-center justify-center shrink-0">
                        <Clock className="w-5 h-5 text-secondary" />
                      </div>
                      <div>
                        <h4 className="font-heading text-sm font-semibold text-foreground">Horaires</h4>
                        <p className="text-sm font-body text-muted-foreground mt-0.5">
                          Lundi - Samedi : 9h00 - 19h00<br />
                          Dimanche : Fermé
                        </p>
                      </div>
                    </div>
                  </CardContent>
                </Card>

                <Link to="/contact">
                  <Button variant="premium" size="lg" className="w-full mt-2">
                    <ShoppingBag className="w-4 h-4" />
                    Planifier votre visite
                  </Button>
                </Link>
              </div>

              {/* Map */}
              <div className="lg:col-span-3">
                <Card className="border-border/50 shadow-card overflow-hidden h-full">
                  <div className="w-full h-[350px] lg:h-full min-h-[350px] bg-muted flex items-center justify-center">
                    <iframe
                      title="Le Marché de Tino - Google Maps"
                      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2699.8!2d-0.4746!3d47.4417!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDfCsDI2JzMwLjEiTiAwwrAyOCczMC42Ilc!5e0!3m2!1sfr!2sfr!4v1"
                      width="100%"
                      height="100%"
                      style={{ border: 0, minHeight: 350 }}
                      allowFullScreen
                      loading="lazy"
                      referrerPolicy="no-referrer-when-downgrade"
                    />
                  </div>
                </Card>
              </div>
            </div>
          </AnimatedSection>
        </div>
      </section>
    </div>
  );
}

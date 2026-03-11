import { useState, useRef } from "react";
import { motion, useInView } from "framer-motion";
import { Card, CardContent } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";
import { Button } from "@/components/ui/button";
import { Label } from "@/components/ui/label";
import { SectionHeader } from "@/components/shared/SectionHeader";
import { STORE_INFO } from "@/data/mockData";
import { toast } from "sonner";
import {
  MapPin,
  Phone,
  Mail,
  Clock,
  Send,
  MessageCircle,
  CheckCircle2,
} from "lucide-react";

const fadeUp = {
  hidden: { opacity: 0, y: 24 },
  visible: { opacity: 1, y: 0, transition: { duration: 0.5 } },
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

export default function ContactPage() {
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    subject: "",
    message: "",
  });
  const [isSubmitting, setIsSubmitting] = useState(false);

  const handleChange = (e) => {
    setFormData((prev) => ({ ...prev, [e.target.name]: e.target.value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!formData.name || !formData.email || !formData.message) {
      toast.error("Veuillez remplir tous les champs obligatoires.");
      return;
    }
    setIsSubmitting(true);
    // Mock submission
    await new Promise((resolve) => setTimeout(resolve, 1200));
    toast.success("Message envoyé avec succès ! Nous vous répondrons rapidement.");
    setFormData({ name: "", email: "", subject: "", message: "" });
    setIsSubmitting(false);
  };

  return (
    <div className="py-12 md:py-20">
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        <SectionHeader
          title="Contactez-nous"
          subtitle="N'hésitez pas à nous contacter pour toute question ou demande d'information."
        />

        <div className="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8">
          {/* Contact info */}
          <div className="lg:col-span-2 space-y-5">
            <AnimatedSection>
              <Card className="border-border/50 shadow-card">
                <CardContent className="p-6 space-y-6">
                  <div className="flex items-start gap-3">
                    <div className="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                      <MapPin className="w-5 h-5 text-primary" />
                    </div>
                    <div>
                      <h4 className="font-heading text-sm font-semibold text-foreground">Adresse</h4>
                      <p className="text-sm font-body text-muted-foreground mt-0.5">
                        {STORE_INFO.address}<br />
                        {STORE_INFO.postalCode} {STORE_INFO.city}<br />
                        {STORE_INFO.quartier}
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
                    <div className="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                      <Mail className="w-5 h-5 text-primary" />
                    </div>
                    <div>
                      <h4 className="font-heading text-sm font-semibold text-foreground">Email</h4>
                      <p className="text-sm font-body text-muted-foreground mt-0.5">{STORE_INFO.email}</p>
                    </div>
                  </div>

                  <div className="flex items-start gap-3">
                    <div className="w-10 h-10 rounded-lg bg-secondary/10 flex items-center justify-center shrink-0">
                      <Clock className="w-5 h-5 text-secondary" />
                    </div>
                    <div>
                      <h4 className="font-heading text-sm font-semibold text-foreground">Horaires</h4>
                      <div className="mt-1 space-y-1">
                        {STORE_INFO.hours.map((item) => (
                          <div key={item.day} className="flex justify-between text-sm font-body">
                            <span className="text-muted-foreground">{item.day}</span>
                            <span className={item.hours === "Fermé" ? "text-destructive" : "text-foreground"}>
                              {item.hours}
                            </span>
                          </div>
                        ))}
                      </div>
                    </div>
                  </div>
                </CardContent>
              </Card>
            </AnimatedSection>

            <AnimatedSection>
              <div className="flex gap-3">
                <a href={`tel:${STORE_INFO.phone.replace(/\s/g, '')}`} className="flex-1">
                  <Button variant="premium" className="w-full gap-2">
                    <Phone className="w-4 h-4" />
                    Appeler
                  </Button>
                </a>
                <a href={STORE_INFO.social.whatsapp} target="_blank" rel="noopener noreferrer" className="flex-1">
                  <Button variant="success" className="w-full gap-2">
                    <MessageCircle className="w-4 h-4" />
                    WhatsApp
                  </Button>
                </a>
              </div>
            </AnimatedSection>
          </div>

          {/* Contact form */}
          <div className="lg:col-span-3">
            <AnimatedSection>
              <Card className="border-border/50 shadow-card">
                <CardContent className="p-6 md:p-8">
                  <h3 className="font-heading text-lg font-semibold text-foreground mb-6">
                    Envoyez-nous un message
                  </h3>
                  <form onSubmit={handleSubmit} className="space-y-5">
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                      <div className="space-y-2">
                        <Label htmlFor="name" className="font-body text-sm">Nom *</Label>
                        <Input
                          id="name"
                          name="name"
                          value={formData.name}
                          onChange={handleChange}
                          placeholder="Votre nom"
                          className="font-body bg-background"
                          required
                        />
                      </div>
                      <div className="space-y-2">
                        <Label htmlFor="email" className="font-body text-sm">Email *</Label>
                        <Input
                          id="email"
                          name="email"
                          type="email"
                          value={formData.email}
                          onChange={handleChange}
                          placeholder="votre@email.com"
                          className="font-body bg-background"
                          required
                        />
                      </div>
                    </div>
                    <div className="space-y-2">
                      <Label htmlFor="subject" className="font-body text-sm">Sujet</Label>
                      <Input
                        id="subject"
                        name="subject"
                        value={formData.subject}
                        onChange={handleChange}
                        placeholder="Sujet de votre message"
                        className="font-body bg-background"
                      />
                    </div>
                    <div className="space-y-2">
                      <Label htmlFor="message" className="font-body text-sm">Message *</Label>
                      <Textarea
                        id="message"
                        name="message"
                        value={formData.message}
                        onChange={handleChange}
                        placeholder="Votre message..."
                        className="font-body bg-background min-h-[140px]"
                        required
                      />
                    </div>
                    <Button
                      type="submit"
                      variant="premium"
                      size="lg"
                      className="w-full sm:w-auto"
                      disabled={isSubmitting}
                    >
                      {isSubmitting ? (
                        <span className="flex items-center gap-2">
                          <svg className="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                            <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                            <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                          </svg>
                          Envoi en cours...
                        </span>
                      ) : (
                        <span className="flex items-center gap-2">
                          <Send className="w-4 h-4" />
                          Envoyer le message
                        </span>
                      )}
                    </Button>
                  </form>
                </CardContent>
              </Card>
            </AnimatedSection>
          </div>
        </div>

        {/* Map */}
        <AnimatedSection className="mt-10">
          <Card className="border-border/50 shadow-card overflow-hidden">
            <div className="w-full h-[350px] md:h-[450px]">
              <iframe
                title="Le Marché de Tino - Localisation"
                src={STORE_INFO.mapEmbedUrl}
                width="100%"
                height="100%"
                style={{ border: 0 }}
                allowFullScreen
                loading="lazy"
                referrerPolicy="no-referrer-when-downgrade"
              />
            </div>
          </Card>
        </AnimatedSection>
      </div>
    </div>
  );
}

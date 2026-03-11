import { Link } from "react-router-dom";
import { MapPin, Phone, Mail, Clock, Instagram, Facebook } from "lucide-react";
import { Separator } from "@/components/ui/separator";
import { STORE_INFO } from "@/data/mockData";

export const Footer = () => {
  return (
    <footer className="bg-accent text-accent-foreground">
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        {/* Main footer */}
        <div className="py-12 md:py-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
          {/* Brand */}
          <div className="sm:col-span-2 lg:col-span-1">
            <Link to="/" className="flex items-center gap-2 mb-4">
              <div className="w-10 h-10 rounded-lg bg-primary flex items-center justify-center">
                <span className="text-primary-foreground font-heading text-lg font-bold">T</span>
              </div>
              <span className="font-heading text-xl font-semibold text-accent-foreground">
                Marché de Tino
              </span>
            </Link>
            <p className="text-sm font-body text-accent-foreground/70 leading-relaxed mb-4">
              Votre épicerie exotique au cœur de Trélazé. Produits africains, antillais, maghrébins et locaux.
            </p>
            {/* Social icons */}
            <div className="flex items-center gap-3">
              <a
                href={STORE_INFO.social.instagram}
                target="_blank"
                rel="noopener noreferrer"
                className="w-9 h-9 rounded-lg bg-accent-foreground/10 flex items-center justify-center hover:bg-primary hover:text-primary-foreground transition-colors duration-200"
                aria-label="Instagram"
              >
                <Instagram className="w-4 h-4" />
              </a>
              <a
                href={STORE_INFO.social.facebook}
                target="_blank"
                rel="noopener noreferrer"
                className="w-9 h-9 rounded-lg bg-accent-foreground/10 flex items-center justify-center hover:bg-primary hover:text-primary-foreground transition-colors duration-200"
                aria-label="Facebook"
              >
                <Facebook className="w-4 h-4" />
              </a>
              <a
                href={STORE_INFO.social.tiktok}
                target="_blank"
                rel="noopener noreferrer"
                className="w-9 h-9 rounded-lg bg-accent-foreground/10 flex items-center justify-center hover:bg-primary hover:text-primary-foreground transition-colors duration-200"
                aria-label="TikTok"
              >
                <svg className="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.88-2.88 2.89 2.89 0 012.88-2.88c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2a6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.34-6.34V9.39a8.24 8.24 0 003.76.91V6.85a4.79 4.79 0 01-.01-.16z"/></svg>
              </a>
              <a
                href={STORE_INFO.social.whatsapp}
                target="_blank"
                rel="noopener noreferrer"
                className="w-9 h-9 rounded-lg bg-accent-foreground/10 flex items-center justify-center hover:bg-secondary hover:text-secondary-foreground transition-colors duration-200"
                aria-label="WhatsApp"
              >
                <svg className="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
              </a>
            </div>
          </div>

          {/* Quick links */}
          <div>
            <h4 className="font-heading text-sm font-semibold mb-4 text-accent-foreground">Navigation</h4>
            <ul className="space-y-2.5">
              {[
                { to: "/", label: "Accueil" },
                { to: "/produits", label: "Nos Produits" },
                { to: "/a-propos", label: "À propos" },
                { to: "/galerie", label: "Galerie" },
                { to: "/actualites", label: "Actualités" },
                { to: "/recettes", label: "Recettes" },
              ].map((item) => (
                <li key={item.to}>
                  <Link
                    to={item.to}
                    className="text-sm font-body text-accent-foreground/60 hover:text-primary transition-colors duration-200"
                  >
                    {item.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Contact info */}
          <div>
            <h4 className="font-heading text-sm font-semibold mb-4 text-accent-foreground">Contact</h4>
            <ul className="space-y-3">
              <li className="flex items-start gap-2.5 text-sm font-body text-accent-foreground/70">
                <MapPin className="w-4 h-4 mt-0.5 text-primary shrink-0" />
                <span>{STORE_INFO.address}<br />{STORE_INFO.postalCode} {STORE_INFO.city}</span>
              </li>
              <li className="flex items-center gap-2.5 text-sm font-body text-accent-foreground/70">
                <Phone className="w-4 h-4 text-primary shrink-0" />
                <span>{STORE_INFO.phone}</span>
              </li>
              <li className="flex items-center gap-2.5 text-sm font-body text-accent-foreground/70">
                <Mail className="w-4 h-4 text-primary shrink-0" />
                <span>{STORE_INFO.email}</span>
              </li>
            </ul>
          </div>

          {/* Opening hours */}
          <div>
            <h4 className="font-heading text-sm font-semibold mb-4 text-accent-foreground">Horaires</h4>
            <ul className="space-y-2">
              {STORE_INFO.hours.map((item) => (
                <li key={item.day} className="flex items-center justify-between text-sm font-body">
                  <span className="text-accent-foreground/60">{item.day}</span>
                  <span className={`${
                    item.hours === "Fermé" ? "text-destructive" : "text-accent-foreground/80"
                  }`}>
                    {item.hours}
                  </span>
                </li>
              ))}
            </ul>
          </div>
        </div>

        <Separator className="bg-accent-foreground/10" />

        {/* Bottom bar */}
        <div className="py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
          <p className="text-xs font-body text-accent-foreground/50">
            © {new Date().getFullYear()} Le Marché de Tino. Tous droits réservés.
          </p>
          <p className="text-xs font-body text-accent-foreground/40">
            Épicerie exotique — {STORE_INFO.quartier}, {STORE_INFO.city}
          </p>
        </div>
      </div>
    </footer>
  );
};

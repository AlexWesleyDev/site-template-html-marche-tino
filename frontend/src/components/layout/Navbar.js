import { useState, useEffect } from "react";
import { Link, useLocation } from "react-router-dom";
import { Button } from "@/components/ui/button";
import { Sheet, SheetContent, SheetTrigger, SheetTitle } from "@/components/ui/sheet";
import { Menu, X, Phone, MapPin } from "lucide-react";
import { STORE_INFO } from "@/data/mockData";

const navLinks = [
  { path: "/", label: "Accueil" },
  { path: "/produits", label: "Produits" },
  { path: "/a-propos", label: "À propos" },
  { path: "/galerie", label: "Galerie" },
  { path: "/actualites", label: "Actualités" },
  { path: "/recettes", label: "Recettes" },
  { path: "/contact", label: "Contact" },
];

export const Navbar = () => {
  const [isScrolled, setIsScrolled] = useState(false);
  const [isOpen, setIsOpen] = useState(false);
  const location = useLocation();

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 20);
    };
    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  const isActive = (path) => {
    if (path === "/") return location.pathname === "/";
    return location.pathname.startsWith(path);
  };

  return (
    <>
      {/* Top info bar */}
      <div className="hidden md:block bg-accent text-accent-foreground">
        <div className="max-w-7xl mx-auto px-6 py-2 flex items-center justify-between text-xs font-body">
          <div className="flex items-center gap-4">
            <span className="flex items-center gap-1.5">
              <MapPin className="w-3 h-3 text-primary" />
              {STORE_INFO.address}, {STORE_INFO.city}
            </span>
            <span className="flex items-center gap-1.5">
              <Phone className="w-3 h-3 text-primary" />
              {STORE_INFO.phone}
            </span>
          </div>
          <div className="flex items-center gap-3">
            <span className="text-muted-foreground">Lun-Sam : 9h-19h</span>
          </div>
        </div>
      </div>

      {/* Main navbar */}
      <nav
        className={`sticky top-0 z-50 border-b transition-shadow duration-300 ${
          isScrolled
            ? "bg-background/95 backdrop-blur-md shadow-md"
            : "bg-background"
        }`}
      >
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <div className="flex items-center justify-between h-16 md:h-18">
            {/* Logo */}
            <Link to="/" className="flex items-center gap-2 group">
              <div className="w-10 h-10 rounded-lg bg-primary flex items-center justify-center">
                <span className="text-primary-foreground font-heading text-lg font-bold">T</span>
              </div>
              <div className="flex flex-col">
                <span className="font-heading text-lg font-semibold leading-tight text-foreground">
                  Marché de Tino
                </span>
                <span className="text-[10px] font-body text-muted-foreground leading-tight hidden sm:block">
                  Épicerie Exotique
                </span>
              </div>
            </Link>

            {/* Desktop Navigation */}
            <div className="hidden lg:flex items-center gap-1">
              {navLinks.map((link) => (
                <Link
                  key={link.path}
                  to={link.path}
                  className={`px-3 py-2 text-sm font-body font-medium rounded-md transition-colors duration-200 ${
                    isActive(link.path)
                      ? "text-primary bg-primary/8"
                      : "text-muted-foreground hover:text-foreground hover:bg-muted"
                  }`}
                >
                  {link.label}
                </Link>
              ))}
            </div>

            {/* CTA & Mobile Menu */}
            <div className="flex items-center gap-3">
              <Link to="/contact" className="hidden md:block">
                <Button variant="premium" size="sm">
                  <Phone className="w-3.5 h-3.5" />
                  Nous contacter
                </Button>
              </Link>

              {/* Mobile menu */}
              <Sheet open={isOpen} onOpenChange={setIsOpen}>
                <SheetTrigger asChild className="lg:hidden">
                  <Button variant="ghost" size="icon">
                    <Menu className="w-5 h-5" />
                  </Button>
                </SheetTrigger>
                <SheetContent side="right" className="w-[300px] bg-background">
                  <SheetTitle className="font-heading text-lg">Menu</SheetTitle>
                  <div className="flex flex-col gap-1 mt-6">
                    {navLinks.map((link) => (
                      <Link
                        key={link.path}
                        to={link.path}
                        onClick={() => setIsOpen(false)}
                        className={`px-4 py-3 text-sm font-body font-medium rounded-lg transition-colors ${
                          isActive(link.path)
                            ? "text-primary bg-primary/8"
                            : "text-muted-foreground hover:text-foreground hover:bg-muted"
                        }`}
                      >
                        {link.label}
                      </Link>
                    ))}
                    <div className="mt-4 pt-4 border-t border-border">
                      <Link to="/contact" onClick={() => setIsOpen(false)}>
                        <Button variant="premium" className="w-full">
                          <Phone className="w-4 h-4" />
                          Nous contacter
                        </Button>
                      </Link>
                    </div>
                  </div>
                </SheetContent>
              </Sheet>
            </div>
          </div>
        </div>
      </nav>
    </>
  );
};

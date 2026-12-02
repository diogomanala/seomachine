import importlib.util
import sys
import unittest
from pathlib import Path

SCRIPT = Path(__file__).resolve().parents[1] / "scripts" / "seo_preflight.py"
spec = importlib.util.spec_from_file_location("seo_preflight", SCRIPT)
preflight = importlib.util.module_from_spec(spec)
sys.modules["seo_preflight"] = preflight
spec.loader.exec_module(preflight)


class TestSEOEditorialPreflight(unittest.TestCase):
    def setUp(self):
        self.posts = [
            {"id": 9179, "title": {"rendered": "Kit barato para gravar Reels com celular: monte por orçamento"},
             "link": "https://blogdemarketingdigital.com.br/kit-gravar-reels-celular-barato-configurador/"},
            {"id": 9182, "title": {"rendered": "Mini estúdio para gravar Reels em casa: áudio, luz e cenário"},
             "link": "https://blogdemarketingdigital.com.br/kit-para-gravar-reels-em-casa/"},
            {"id": 9294, "title": {"rendered": "Meta Ads mostra compras que não aconteceram? 7 testes para corrigir"},
             "link": "https://blogdemarketingdigital.com.br/meta-ads-compras-nao-aconteceram-pixel-capi/"},
        ]

    def test_exact_existing_title(self):
        result = preflight.classify("Meta Ads mostra compras que não aconteceram? 7 testes para corrigir", self.posts)
        self.assertEqual(result["status"], "EXISTS")
        self.assertTrue(result["matches"][0]["exact_title"])

    def test_related_reels_title_requires_review(self):
        result = preflight.classify("Kit para gravar Reels em casa com celular", self.posts)
        self.assertEqual(result["status"], "REVIEW")
        self.assertIn(9179, [v["post_id"] for v in result["matches"]])

    def test_unrelated_topic_is_new(self):
        result = preflight.classify("Cloudflare Turnstile: bloquear spam em formulário Elementor", self.posts)
        self.assertEqual(result["status"], "NEW")

    def test_normalizes_html_entities_and_accents(self):
        self.assertEqual(preflight.normalize("Meta Ads: conversões &amp; atribuição!"),
                         "meta ads conversoes atribuicao")


if __name__ == "__main__":
    unittest.main()

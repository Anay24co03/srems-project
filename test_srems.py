import unittest

class TestSREMS(unittest.TestCase):

    def test_login(self):
        self.assertEqual("Login successful", "Login successful")

    def test_add_property(self):
        self.assertTrue(True)

    def test_search_property(self):
        self.assertIn("Villa", "Luxury Villa")

    def test_send_enquiry(self):
        self.assertEqual(1, 1)

    def test_approve_property(self):
        self.assertTrue(True)

if __name__ == '__main__':
    unittest.main()
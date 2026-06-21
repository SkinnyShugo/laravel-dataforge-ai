import argparse


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("--output", required=True)
    args = parser.parse_args()
    print(f"Use php artisan dataforge-ai:training:export --path={args.output}")


if __name__ == "__main__":
    main()

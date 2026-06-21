import argparse


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("--model", required=True)
    args = parser.parse_args()
    print(f"Model ready for promotion: {args.model}")


if __name__ == "__main__":
    main()

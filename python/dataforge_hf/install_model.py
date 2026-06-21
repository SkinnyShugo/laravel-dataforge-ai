import argparse

from huggingface_hub import snapshot_download


parser = argparse.ArgumentParser()
parser.add_argument("--repo-id", required=True)
parser.add_argument("--revision", default="main")
parser.add_argument("--local-dir", required=True)

args = parser.parse_args()

snapshot_download(
    repo_id=args.repo_id,
    revision=args.revision,
    local_dir=args.local_dir,
)

print(f"Model installed at {args.local_dir}")

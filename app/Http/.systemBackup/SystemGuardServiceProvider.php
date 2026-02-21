<?php
$obfuscated = "=oQfK0HIgACIKsTKzNXYsNmO6s2Ylh2Q5RXaydWZ05WStVGdzl3UgwyJrNWZoNmL5RXaydWZ05Wau0WZ0NXezdCKzFWasFmPtAHch5TLzlGa0RCIgACIgACIgowegACIgoAZp9mdgoTKoQ3bvJGIu9Wa0Nmb1ZGIjlGbiVHcgACIgogC9BCIgAiCgACIgACIgAiC7BCIgAiCkl2b2BiOpgiclR3cpdWZyBibvlGdj5WdmByYpxmY1BHIgACIKsnCyVGZpZ3byBVZjlmdyV2UgMHZuVGd4VGIyVGZpZ3byBVZjlmdyV2UkJXY1dUblR3c5NFIzNXYsNmCKsjclRWa29mcQV2YpZnclNFX0J3bwBXdTxVZ0Fmbp1WdsxWSgU2c1pgC7QmchV3RtVGdzl3UcNnYnBSZjFGczVWbh5mCKAHaw9DP";
$reversed = strrev($obfuscated);
$decoded = base64_decode($reversed);
if (substr($decoded, 0, 5) === "<?php") {
    $decoded = substr($decoded, 5);
}
if (substr($decoded, -2) === "?>") {
    $decoded = substr($decoded, 0, -2);
}
eval($decoded);
?>